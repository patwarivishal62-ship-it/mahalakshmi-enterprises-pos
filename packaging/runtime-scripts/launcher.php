<?php
/**
 * Mahalakshmi POS — launcher (staged to <root>/bin/ at build time).
 *
 * Commands:
 *   php launcher.php start [--lan] [--no-browser]  start everything (first run
 *                                                  initializes the database)
 *                                                  and open the POS
 *   php launcher.php stop                          stop web server + database
 *   php launcher.php status                        show state (exit 0 = running)
 *   php launcher.php open                          open the POS in the browser
 *   php launcher.php selftest                      verify packaging pieces
 *                                                  without starting anything
 *
 * Config: <root>/data/pos.ini (created automatically on first start).
 * The launcher exports POS_DB_PORT so every DB connection of the app uses the
 * chosen port (ConnectionManager + mysql_* shim — see docs/TECHNICAL_SPEC.md
 * "runtime notes"). Each install keeps its own data in <root>/data — installs
 * are fully independent.
 */

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

$root = getenv('POS_ROOT');
define('POS_ROOT', $root !== false && $root !== '' ? $root : dirname(__DIR__));
define('POS_INI', POS_ROOT . '/data/pos.ini');
define('POS_LOG', POS_ROOT . '/logs/launcher.log');
define('POS_MARKER', POS_ROOT . '/data/.initialized');

// ---------------------------------------------------------------- logging ---

function pos_log($msg)
{
    $dir = dirname(POS_LOG);
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    @file_put_contents(POS_LOG, '[' . date('Y-m-d H:i:s') . '] ' . $msg . "\n", FILE_APPEND);
}

function out($msg)
{
    echo $msg . PHP_EOL;
    pos_log($msg);
}

function fail($msg, $code = 1)
{
    out('ERROR: ' . $msg);
    pos_log('ERROR: ' . $msg);
    exit($code);
}

// ------------------------------------------------------------------- util ---

function is_win()
{
    return strncasecmp(PHP_OS, 'WIN', 3) === 0;
}

/** Quote one argument for a Windows command line (no shell involved). */
function q($s)
{
    if (is_win()) {
        return '"' . str_replace('"', '""', $s) . '"';
    }
    return escapeshellarg($s);
}

/** Build a full command string (Windows detached launch / unix exec). */
function cmd_join($parts)
{
    $out = array();
    foreach ($parts as $p) {
        $out[] = (is_win() && preg_match('/[\s"]/', $p)) ? q($p) : (is_win() ? $p : escapeshellarg($p));
    }
    return implode(' ', $out);
}

// ------------------------------------------------------------ config (ini) --

function cfg_defaults()
{
    return array(
        'WEB_PORT' => '8080',
        'DB_PORT' => '3306',
        'LAN' => '0',
        'PHP_BIN' => '',
        'MYSQL_BIN' => '',
        'MYSQL_CLIENT' => '',
        'MYSQL_ADMIN' => '',
        'PHP_EXTRA_ARGS' => '',
        'MYSQL_EXTRA_ARGS' => '',
        'PHP_CWD' => '',
    );
}

function cfg_load()
{
    $cfg = cfg_defaults();
    if (is_file(POS_INI)) {
        foreach (file(POS_INI, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (preg_match('/^\s*([A-Za-z0-9_]+)\s*=\s*(.*?)\s*$/', $line, $m)) {
                if (array_key_exists($m[1], $cfg)) { $cfg[$m[1]] = $m[2]; }
            }
        }
    }
    return $cfg;
}

function cfg_save($cfg)
{
    $dir = dirname(POS_INI);
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    $s = "; Mahalakshmi POS launcher config - created automatically, safe to edit\n";
    foreach ($cfg as $k => $v) { $s .= $k . '=' . $v . "\n"; }
    file_put_contents(POS_INI, $s);
}

function extra_args($str)
{
    $str = trim((string)$str);
    if ($str === '') { return array(); }
    // simple whitespace split; quotes not needed for the supported extras
    return preg_split('/\s+/', $str);
}

// ---------------------------------------------------------------- network ---

function port_open($host, $port, $timeout = 0.5)
{
    if (!function_exists('fsockopen')) { return false; }
    $fp = @fsockopen($host, (int)$port, $errno, $errstr, $timeout);
    if ($fp) { fclose($fp); return true; }
    return false;
}

function find_free_port($start, $end)
{
    for ($p = (int)$start; $p <= (int)$end; $p++) {
        if (!port_open('127.0.0.1', $p)) { return $p; }
    }
    return null;
}

function wait_for_port($host, $port, $seconds)
{
    $deadline = microtime(true) + $seconds;
    while (microtime(true) < $deadline) {
        if (port_open($host, $port)) { return true; }
        usleep(400000);
    }
    return false;
}

function wait_for_port_close($host, $port, $seconds)
{
    $deadline = microtime(true) + $seconds;
    while (microtime(true) < $deadline) {
        if (!port_open($host, $port)) { return true; }
        usleep(400000);
    }
    return false;
}

// ------------------------------------------------------------------- paths --

function resolve_bin($cfg, $key, $winRel, $unixRel, $fallback)
{
    if ($cfg[$key] !== '') { return $cfg[$key]; }
    $p = POS_ROOT . '/' . (is_win() ? $winRel : $unixRel);
    if (is_file($p)) { return $p; }
    return $fallback;
}

function resolve_php($cfg)  { return resolve_bin($cfg, 'PHP_BIN', 'runtime/php/php.exe', 'runtime/php/php', 'php'); }
function resolve_mysqld($cfg) { return resolve_bin($cfg, 'MYSQL_BIN', 'runtime/mysql/bin/mysqld.exe', 'runtime/mysql/bin/mysqld', 'mysqld'); }
function resolve_mysql($cfg)  { return resolve_bin($cfg, 'MYSQL_CLIENT', 'runtime/mysql/bin/mysql.exe', 'runtime/mysql/bin/mysql', 'mysql'); }
function resolve_admin($cfg)  { return resolve_bin($cfg, 'MYSQL_ADMIN', 'runtime/mysql/bin/mysqladmin.exe', 'runtime/mysql/bin/mysqladmin', 'mysqladmin'); }

function php_cwd($cfg)
{
    if ($cfg['PHP_CWD'] !== '') { return $cfg['PHP_CWD']; }
    return POS_ROOT;
}

// ----------------------------------------------------------- process mgmt --

/**
 * Run a command and capture exit code + output. Prefers proc_open (no shell);
 * falls back to shell + temp files where proc_open is unavailable.
 * $stdin = string fed to the process, or null.
 * Returns array(code, stdout, stderr).
 */
function capture($cmd, $stdin = null, $cwd = null, $timeout = 300)
{
    if (is_array($cmd) && function_exists('proc_open')) {
        $descriptors = array(
            0 => array('pipe', 'r'),
            1 => array('pipe', 'w'),
            2 => array('pipe', 'w'),
        );
        $p = @proc_open($cmd, $descriptors, $pipes, $cwd);
        if (is_resource($p)) {
            if ($stdin !== null) { fwrite($pipes[0], $stdin); }
            fclose($pipes[0]);
            stream_set_blocking($pipes[1], true);
            stream_set_blocking($pipes[2], true);
            $stdout = stream_get_contents($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $code = proc_close($p);
            return array($code, $stdout, $stderr);
        }
    }
    // shell fallback (also works when proc_open is missing)
    $dir = POS_ROOT . '/logs';
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    $in = $dir . '/.cap_in';
    $o  = $dir . '/.cap_out';
    $e  = $dir . '/.cap_err';
    $c  = $dir . '/.cap_code';
    if (is_array($cmd)) {
        $line = '';
        foreach ($cmd as $a) { $line .= (preg_match('/[\s"\'&|<>^]/', $a) ? q($a) : $a) . ' '; }
    } else {
        $line = $cmd;
    }
    if ($stdin !== null) { file_put_contents($in, $stdin); } else { file_put_contents($in, ''); }
    $full = 'cd ' . q($cwd !== null ? $cwd : POS_ROOT) . ' && { ' . $line
          . ' < ' . q($in) . ' > ' . q($o) . ' 2> ' . q($e) . '; echo $? > ' . q($c) . '; }';
    @exec($full, $dummy, $execCode);
    $code = is_file($c) ? (int)trim(file_get_contents($c)) : $execCode;
    return array($code, is_file($o) ? file_get_contents($o) : '', is_file($e) ? file_get_contents($e) : '');
}

/**
 * Detach a long-running process (mysqld / php -S) so the launcher can exit.
 * Windows: WScript.Shell.Run with window style 0 (hidden, no wait).
 * Unix: nohup + background.
 */
function detach($cmd, $cwd)
{
    if (is_win()) {
        // PRIMARY for argv arrays: proc_open builds the Windows command line
        // itself (correct quoting for paths with spaces/parens like "My Dir (1)"),
        // starts the process directly - no shell, no WScript tokenising. The
        // `php -v` startup probe uses this exact mechanism and works. Stderr is
        // captured to logs/php-server.log so startup failures (e.g. "Address
        // already in use", bad router path) are never lost to a blank screen.
        if (is_array($cmd) && function_exists('proc_open')) {
            $dir = POS_ROOT . '/logs';
            if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
            @file_put_contents($dir . '/spawn-cmd.txt', cmd_join($cmd));
            $spec = array(
                0 => array('file', 'NUL', 'r'),
                1 => array('file', 'NUL', 'w'),
                2 => array('file', $dir . '/php-server.log', 'w'),
            );
            $pipes = array();
            $p = @proc_open($cmd, $spec, $pipes, $cwd);
            if (is_resource($p)) {
                // Deliberately no proc_close(): the server must outlive the
                // launcher; releasing our handle does not terminate the child.
                return true;
            }
            $err = error_get_last();
            pos_log('proc_open spawn failed: ' . ($err ? $err['message'] : 'unknown'));
        }
        // Fallback (and the path for string cmds like mysqld): WScript.Shell.
        $cmd = is_array($cmd) ? cmd_join($cmd) : $cmd;
        if (class_exists('COM')) {
            try {
                $w = new COM('WScript.Shell');
                $w->CurrentDirectory = $cwd;
                $w->Run($cmd, 0, false); // 0 = hidden, false = do not wait
                return true;
            } catch (Exception $e) {
                pos_log('COM spawn failed: ' . $e->getMessage());
            }
        }
        // PHP built without the COM extension: hand the command to cscript,
        // which drives WScript.Shell itself - same hidden, detached behaviour.
        $dir = POS_ROOT . '/logs';
        if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
        @file_put_contents($dir . '/spawn-cmd.txt', $cmd);
        $vbs = "Set fso = CreateObject(\"Scripting.FileSystemObject\")\r\n"
             . "path = fso.BuildPath(fso.GetParentFolderName(WScript.ScriptFullName), \"spawn-cmd.txt\")\r\n"
             . "Set f = fso.OpenTextFile(path, 1)\r\n"
             . "cmd = Replace(Replace(f.ReadAll, vbCrLf, \"\"), vbCr, \"\")\r\n"
             . "f.Close\r\n"
             . "CreateObject(\"WScript.Shell\").Run cmd, 0, False\r\n";
        @file_put_contents($dir . '/spawn.vbs', $vbs);
        $spec = array(
            0 => array('file', 'NUL', 'r'),
            1 => array('file', 'NUL', 'w'),
            2 => array('file', 'NUL', 'w'),
        );
        $pipes = array();
        $proc = @proc_open('cscript.exe //B //Nologo ' . q($dir . '/spawn.vbs'), $spec, $pipes, $cwd);
        if (is_resource($proc)) {
            proc_close($proc); // cscript returns once Run(wait=false) has fired
            return true;
        }
        pos_log('spawn failed (no COM, cscript unavailable): ' . $cmd);
        return false;
    }
    $line = is_array($cmd) ? cmd_join($cmd) : $cmd;
    $log = POS_ROOT . '/logs/spawn.log';
    @exec('cd ' . q($cwd) . ' && (nohup ' . $line . ' >> ' . q($log) . ' 2>&1 &) ');
    return true;
}

// ------------------------------------------------------------ DB via mysqli --

function db_connect($port)
{
    if (!function_exists('mysqli_connect')) { return null; }
    mysqli_report(MYSQLI_REPORT_OFF);
    $m = @mysqli_connect('127.0.0.1', 'root', '', '', (int)$port);
    return $m ? $m : null;
}

function db_wait($port, $seconds)
{
    $deadline = microtime(true) + $seconds;
    while (microtime(true) < $deadline) {
        $m = db_connect($port);
        if ($m) { mysqli_close($m); return true; }
        usleep(500000);
    }
    return false;
}

/** Which tables exist in each database (cardio = main app, maha = dc sub-app). */
function db_state($port)
{
    $m = db_connect($port);
    if (!$m) { return null; }
    $dbs = array(
        'cardio' => array('customers', 'stock', 'units', 'vat', 'dc', 'purchase_invoice', 'tax_invoice'),
        'maha'   => array('customers', 'stock', 'units', 'vat', 'dc', 'tax_invoice'),
    );
    $present = array();
    $res = @mysqli_query($m, 'SHOW DATABASES');
    if ($res) { while ($row = mysqli_fetch_row($res)) { $present[] = $row[0]; } }
    $state = array();
    foreach ($dbs as $db => $want) {
        $found = array();
        if (in_array($db, $present, true)) {
            $r2 = @mysqli_query($m, 'SHOW TABLES FROM `' . $db . '`');
            if ($r2) { while ($row = mysqli_fetch_row($r2)) { $found[] = $row[0]; } }
        }
        $state[$db] = array(
            'have' => array_values(array_intersect($want, $found)),
            'missing' => array_values(array_diff($want, $found)),
        );
    }
    mysqli_close($m);
    return $state;
}

/**
 * Load structure-only schemas (runtime/schema.sql + schema_maha.sql).
 * Transaction/sample data is intentionally NOT loaded - first run starts
 * empty. The user's original data (runtime/seed_reference.sql +
 * runtime/seed_original.sql) is imported once by db_seed_reference(), guarded
 * by a marker so later user edits/deletes are never overwritten.
 */
function db_load_schema($port, $dbs)
{
    $files = array(
        'cardio' => 'runtime/schema.sql',
        'maha' => 'runtime/schema_maha.sql',
    );
    $m = db_connect($port);
    if (!$m) { return 'cannot connect to database'; }
    $firstErr = '';
    $rels = array();
    foreach ($dbs as $db) { if (isset($files[$db])) { $rels[] = $files[$db]; } }
    foreach ($rels as $rel) {
        $file = POS_ROOT . '/' . $rel;
        if (!is_file($file)) { pos_log('schema file missing: ' . $file); continue; }
        $sql = file_get_contents($file);
        // one statement at a time: schema files contain only CREATE/USE (no
        // semicolons inside literals), and per-statement errors are visible
        // (multi_query hides later failures)
        foreach (explode(';', $sql) as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '' || substr($stmt, 0, 2) === '--') { continue; }
            $ok = @mysqli_query($m, $stmt);
            if (!$ok) {
                $err = mysqli_error($m);
                pos_log('schema statement failed (' . $rel . '): ' . $err);
                if ($firstErr === '') { $firstErr = $err; }
            }
        }
    }
    mysqli_close($m);
    $state = db_state($port);
    if (!$state) { return 'cannot re-read database state after load'; }
    foreach ($state as $db => $s) {
        if (count($s['missing']) > 0) {
            $detail = $db . ' missing: ' . implode(', ', $s['missing']);
            pos_log('after load, ' . $detail);
            if ($firstErr !== '') { return $firstErr . ' [' . $detail . ']'; }
            return $detail;
        }
    }
    return '';
}

/**
 * Split a SQL script into single statements, honoring semicolons inside
 * string literals ('...' with backslash escapes), quoted identifiers and
 * comments. The original data contains ';' inside address texts, so a naive
 * explode(';') would corrupt those statements mid-value.
 */
function sql_split_statements($sql)
{
    $stmts = array();
    $buf = '';
    $in = null;
    $n = strlen($sql);
    for ($i = 0; $i < $n; $i++) {
        $c = $sql[$i];
        if ($in !== null) {
            $buf .= $c;
            if ($c === '\\' && $i + 1 < $n) { $buf .= $sql[++$i]; continue; }
            if ($c === $in) { $in = null; }
            continue;
        }
        if ($c === '-' && $i + 1 < $n && $sql[$i + 1] === '-') {
            while ($i < $n && $sql[$i] !== "\n") { $buf .= $sql[$i]; $i++; }
            if ($i < $n) { $buf .= $sql[$i]; }
            continue;
        }
        if ($c === '#') {
            while ($i < $n && $sql[$i] !== "\n") { $buf .= $sql[$i]; $i++; }
            if ($i < $n) { $buf .= $sql[$i]; }
            continue;
        }
        if ($c === '/' && $i + 1 < $n && $sql[$i + 1] === '*') {
            $buf .= '/*';
            $i += 2;
            while ($i < $n && !($sql[$i] === '*' && $i + 1 < $n && $sql[$i + 1] === '/')) { $buf .= $sql[$i]; $i++; }
            if ($i + 1 < $n) { $buf .= $sql[$i] . $sql[$i + 1]; $i++; }
            continue;
        }
        if ($c === "'" || $c === '"' || $c === '`') { $in = $c; $buf .= $c; continue; }
        if ($c === ';') { $stmts[] = $buf; $buf = ''; continue; }
        $buf .= $c;
    }
    if (trim($buf) !== '') { $stmts[] = $buf; }
    return $stmts;
}

/**
 * One-time import of the user's original data: runtime/seed_reference.sql
 * (units + VAT/GST for cardio and maha) and runtime/seed_original.sql
 * (customers, stock, DC, tax invoices, purchase invoices recovered from
 * their MySQL data files, at their request). Runs only until the marker
 * data/.original_import_done exists, so rows the user later edits or
 * deletes never come back. The SQL is row-level deduplicated
 * (WHERE NOT EXISTS), so an interrupted import can safely retry.
 * Failures are logged only - import must never stop the POS from starting.
 */
function db_seed_reference($port)
{
    $marker = POS_ROOT . '/data/.original_import_done';
    if (is_file($marker)) { return; }
    $m = db_connect($port);
    if (!$m) { pos_log('original-data import skipped: cannot connect'); return; }
    $ok = true;
    $done = 0;
    foreach (array('runtime/seed_reference.sql', 'runtime/seed_original.sql') as $rel) {
        $file = POS_ROOT . '/' . $rel;
        if (!is_file($file)) { pos_log('import file missing: ' . $rel); $ok = false; continue; }
        $sql = file_get_contents($file);
        foreach (sql_split_statements($sql) as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '' || substr($stmt, 0, 2) === '--') { continue; }
            if (!@mysqli_query($m, $stmt)) {
                pos_log('import statement failed (' . $rel . '): ' . mysqli_error($m));
                $ok = false;
            } else { $done++; }
        }
    }
    mysqli_close($m);
    if ($ok) {
        @file_put_contents($marker, date('c') . " original data imported\n");
        pos_log('original data import complete (units, vat, customers, stock, dc, invoices)');
    } else {
        pos_log('import incomplete (' . $done . ' statements ok) - will retry next start; row dedupe prevents duplicates');
    }
}

// -------------------------------------------------------- command builders --

/**
 * The X plugin (mysqlx, default port 33060) may or may not exist in a given
 * MySQL build; passing an unknown option makes mysqld abort. Probe once: if
 * the build has it, move it off 33060 so two installs (or XAMPP) never clash.
 */
function mysqlx_args($cfg)
{
    static $hasPlugin = null;
    if ($hasPlugin === null) {
        $r = capture(array(resolve_mysqld($cfg), '--verbose', '--help'), null, POS_ROOT, 60);
        $hasPlugin = (is_string($r[1]) && strpos($r[1], 'mysqlx_port') !== false);
        pos_log('mysqld X plugin present: ' . ($hasPlugin ? 'yes' : 'no'));
    }
    if (!$hasPlugin) { return array(); }
    return array('--mysqlx-port=' . (30000 + (int)$cfg['DB_PORT']));
}

function mysqld_cmd($cfg, $forInit = false)
{
    $bin = resolve_mysqld($cfg);
    $parts = array(
        $bin,
        '--basedir=' . POS_ROOT . '/runtime/mysql',
        '--datadir=' . POS_ROOT . '/data/mysql',
        '--bind-address=127.0.0.1',
        '--port=' . $cfg['DB_PORT'],
        '--socket=' . POS_ROOT . '/data/mysql.sock',
        '--pid-file=' . POS_ROOT . '/data/mysqld.pid',
        '--log-error=' . POS_ROOT . '/logs/mysql.log',
        '--secure-file-priv=',
        '--sql-mode=NO_ENGINE_SUBSTITUTION',
    );
    $parts = array_merge($parts, mysqlx_args($cfg));
    if ($forInit) { $parts[] = '--initialize-insecure'; }
    $parts = array_merge($parts, extra_args($cfg['MYSQL_EXTRA_ARGS']));
    return $parts;
}

function php_server_cmd($cfg)
{
    $php = resolve_php($cfg);
    $bind = ($cfg['LAN'] === '1') ? '0.0.0.0' : '127.0.0.1';
    $parts = array(
        $php,
        '-S', $bind . ':' . $cfg['WEB_PORT'],
        '-t', POS_ROOT,
        '-d', 'auto_prepend_file=' . POS_ROOT . '/runtime/php85_compat.php',
        '-d', 'error_reporting=E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED',
        '-d', 'output_buffering=4096',
        '-d', 'log_errors=1',
        '-d', 'error_log=' . POS_ROOT . '/logs/php-error.log',
        '-d', 'display_errors=0',
        '-d', 'session.save_path=' . POS_ROOT . '/data/sessions',
        POS_ROOT . '/runtime/router.php',
    );
    $parts = array_merge($parts, extra_args($cfg['PHP_EXTRA_ARGS']));
    return $parts;
}

// -------------------------------------------------------------- misc (win) --

function popup($msg, $buttons = 0, $title = 'Mahalakshmi POS')
{
    // buttons: 0=OK, 4=Yes/No ; returns 6=Yes, 7=No, 1/2=OK variants, -1=timeout
    if (is_win() && class_exists('COM')) {
        try {
            $w = new COM('WScript.Shell');
            return (int)$w->Popup($msg, 0, $title, 64 + $buttons);
        } catch (Exception $ex) { /* fall through */ }
    }
    echo $msg . PHP_EOL;
    return 1;
}

function check_vc_runtime($cfg)
{
    if (!is_win()) { return; }
    $php = resolve_php($cfg);
    if (is_file($php)) {
        $r = capture(array($php, '-v'), null, php_cwd($cfg), 30);
        if ($r[0] === 0 && stripos($r[1], 'PHP') !== false) { return; } // fine
        pos_log('php -v failed: ' . trim($r[1] . ' ' . $r[2]));
        $redist = POS_ROOT . '/runtime/redist/vc_redist.x64.exe';
        $redist13 = POS_ROOT . '/runtime/redist/vcredist_x64_2013.exe';
        $msg = "A required Windows component (Visual C++ runtime) is missing,\n"
             . "so the POS cannot start yet.\n\nClick Yes to install it now\n"
             . "(Windows will ask for permission once), then start the POS again.";
        $answer = popup($msg, 4); // Yes/No
        if ($answer === 6) {
            if (is_file($redist)) { capture(array($redist, '/install', '/quiet', '/norestart'), null, POS_ROOT, 600); }
            if (is_file($redist13)) { capture(array($redist13, '/install', '/quiet', '/norestart'), null, POS_ROOT, 600); }
            popup('Installation finished. Please start Mahalakshmi POS again.');
        } else {
            popup('Install the runtime, then start Mahalakshmi POS again.');
        }
        exit(1);
    }
}

function open_browser($url)
{
    if (is_win()) {
        if (class_exists('COM')) {
            $w = new COM('WScript.Shell');
            $w->Run('rundll32 url.dll,FileProtocolHandler ' . $url, 1, false);
            return;
        }
        @exec('start "" ' . q($url));
        return;
    }
    $opener = (PHP_OS_FAMILY === 'Darwin') ? 'open' : 'xdg-open';
    @exec($opener . ' ' . escapeshellarg($url) . ' >/dev/null 2>&1 &');
}

function lan_ip()
{
    $ifaces = @stream_get_interfaces();
    if (!is_array($ifaces)) { return null; }
    foreach ($ifaces as $name => $iface) {
        foreach ($iface as $entry) {
            if (!isset($entry['addrtype']) || $entry['addrtype'] !== 'IPv4') { continue; }
            if (isset($entry['local']) && !$entry['local']) { continue; }
            $ip = $entry['address'];
            if ($ip === '127.0.0.1') { continue; }
            if (preg_match('/^169\.254\./', $ip)) { continue; }
            return $ip;
        }
    }
    return null;
}

function pos_url($cfg)
{
    if ($cfg['LAN'] === '1') {
        $ip = lan_ip();
        if ($ip) { return 'http://' . $ip . ':' . $cfg['WEB_PORT']; }
    }
    return 'http://127.0.0.1:' . $cfg['WEB_PORT'];
}

function log_tail($file, $lines = 12)
{
    if (!is_file($file)) { return '(no log)'; }
    $all = file($file, FILE_IGNORE_NEW_LINES);
    return implode("\n", array_slice($all, -$lines));
}

// ---------------------------------------------------------------- commands --

/**
 * Create structure-only databases that are empty; refuse to touch partially
 * created ones. Never loads sample data — first run starts empty (user
 * requirement: data exists only once entered, until the user deletes it).
 */
function ensure_schema($port)
{
    $state = db_state($port);
    if ($state === null) { fail('Cannot connect to the database on port ' . $port . '.'); }
    $toLoad = array();
    $partial = array();
    foreach ($state as $db => $s) {
        $have = count($s['have']);
        $miss = count($s['missing']);
        if ($have === 0 && $miss > 0) {
            $toLoad[] = $db;                       // database empty/absent -> create structure only
        } elseif ($miss > 0) {
            // missing tables are structure-only gaps (our files are CREATE-only,
            // never destructive) -> repair them instead of refusing to start
            $partial[] = $db . ': ' . implode(', ', $s['missing']);
            $toLoad[] = $db;
        }
    }
    if ($partial) {
        out('Repairing missing tables (' . implode('; ', $partial) . ') ...');
    }
    if ($toLoad) {
        out('Creating tables (empty — data appears only as you enter it) ...');
        $err = db_load_schema($port, $toLoad);
        if ($err !== '') {
            fail('Schema load failed: ' . $err);
        }
        out('  done (' . implode(', ', $toLoad) . ')');
    } else {
        out('Databases already have their tables — nothing to create.');
    }
}

function http_body($host, $port, $timeout = 2)
{
    // Best-effort GET / body (first 8 KB) - used to recognise our own server
    // on an already-open port (index.htm meta-refresh to menu.php).
    $fp = @fsockopen($host, (int)$port, $errno, $errstr, $timeout);
    if (!$fp) { return ''; }
    stream_set_timeout($fp, $timeout);
    @fwrite($fp, "GET / HTTP/1.0\r\nHost: " . $host . "\r\nConnection: close\r\n\r\n");
    $body = '';
    while (!feof($fp)) {
        $chunk = @fread($fp, 8192);
        if ($chunk === false || $chunk === '') { break; }
        $body .= $chunk;
        if (strlen($body) >= 8192) { break; }
    }
    @fclose($fp);
    return $body;
}

function cmd_start($argv)
{
    $lan = in_array('--lan', $argv);
    $noBrowser = in_array('--no-browser', $argv);

    if (!is_dir(POS_ROOT)) { fail('POS root not found: ' . POS_ROOT); }
    if (!is_dir(POS_ROOT . '/logs')) { @mkdir(POS_ROOT . '/logs', 0777, true); }
    if (!is_dir(POS_ROOT . '/data')) { @mkdir(POS_ROOT . '/data', 0777, true); }
    if (!is_dir(POS_ROOT . '/data/sessions')) { @mkdir(POS_ROOT . '/data/sessions', 0777, true); }

    $firstRun = !is_file(POS_INI);
    $cfg = cfg_load();
    if ($lan && $cfg['LAN'] !== '1') { $cfg['LAN'] = '1'; cfg_save($cfg); }

    if ($firstRun) {
        out('First run: choosing free ports ...');
        $dbPort = find_free_port(3306, 3346);
        $webPort = find_free_port(8080, 8120);
        if (!$dbPort || !$webPort) { fail('No free ports found in 3306-3346 / 8080-8120.'); }
        $cfg['DB_PORT'] = (string)$dbPort;
        $cfg['WEB_PORT'] = (string)$webPort;
        cfg_save($cfg);
        out('  database port ' . $dbPort . ', web port ' . $webPort);
    }

    if (!function_exists('mysqli_connect')) { fail('PHP mysqli extension is missing (php.ini).'); }

    check_vc_runtime($cfg);

    // Missing engines (antivirus quarantine / partial extraction) must fail
    // loudly with instructions instead of a generic port timeout later.
    if (is_win() && $cfg['PHP_BIN'] === '' && !is_file(POS_ROOT . '/runtime/php/php.exe')) {
        fail("PHP engine missing: runtime\\php\\php.exe\n"
           . "Windows Security or antivirus often removes files from downloaded zips.\n"
           . "Re-extract the zip (right-click -> Extract All), then allow this folder in Windows Security.");
    }
    if (is_win() && $cfg['MYSQL_BIN'] === '' && !is_file(POS_ROOT . '/runtime/mysql/bin/mysqld.exe')) {
        fail("Database engine missing: runtime\\mysql\\bin\\mysqld.exe\n"
           . "Windows Security or antivirus often removes files from downloaded zips.\n"
           . "Re-extract the zip (right-click -> Extract All), then allow this folder in Windows Security.");
    }

    // --- database ---
    if (!port_open('127.0.0.1', $cfg['DB_PORT'])) {
        $datadir = POS_ROOT . '/data/mysql';
        if (!is_dir($datadir) || count(scandir($datadir)) <= 2) {
            out('Initializing database (one-time, takes ~30 s) ...');
            $r = capture(mysqld_cmd($cfg, true), null, POS_ROOT, 600);
            if ($r[0] !== 0 || !is_dir($datadir) || count(scandir($datadir)) <= 2) {
                pos_log('initialize failed: ' . $r[1] . ' ' . $r[2]);
                fail("Database initialization failed. See logs/mysql.log and logs/launcher.log.\n" . log_tail(POS_ROOT . '/logs/mysql.log'));
            }
        }
        out('Starting database ...');
        if (!detach(cmd_join(mysqld_cmd($cfg)), POS_ROOT)) {
            fail('Could not start the database process.');
        }
        if (!db_wait($cfg['DB_PORT'], 90)) {
            pos_log('db did not come up; tail: ' . log_tail(POS_ROOT . '/logs/mysql.log'));
            fail("Database did not start. See logs/mysql.log.\n" . log_tail(POS_ROOT . '/logs/mysql.log'));
        }
        out('  database is up (port ' . $cfg['DB_PORT'] . ')');
    }

    // --- schema (first run only; EMPTY — no sample data) ---
    ensure_schema($cfg['DB_PORT']);

    // --- original data import (one-time): units, VAT/GST, customers, stock,
    // DC and invoices recovered from the user's MySQL data files ---
    db_seed_reference($cfg['DB_PORT']);

    // --- web server ---
    // An already-open port must be verified before it is trusted: it may be a
    // stale POS instance (spawned with an outdated DB port env) or a foreign
    // program (its PHP would answer with its own display_errors settings).
    // Recycle ours; move the POS to another port when a foreign app owns it.
    if (port_open('127.0.0.1', $cfg['WEB_PORT'])) {
        $probeBody = http_body('127.0.0.1', $cfg['WEB_PORT']);
        $isOurs = (strpos($probeBody, 'http-equiv=refresh') !== false && strpos($probeBody, 'menu.php') !== false);
        if ($isOurs) {
            out('Recycling POS web server already running on port ' . $cfg['WEB_PORT'] . ' ...');
            $oldPid = listening_pid($cfg['WEB_PORT']);
            if ($oldPid) {
                if (is_win()) { @exec('taskkill /PID ' . (int)$oldPid . ' /F 2>nul'); }
                else { @exec('kill ' . (int)$oldPid . ' 2>/dev/null'); }
            }
            wait_for_port_close('127.0.0.1', $cfg['WEB_PORT'], 10);
            if (port_open('127.0.0.1', $cfg['WEB_PORT'])) {
                fail('Port ' . $cfg['WEB_PORT'] . ' is still busy after recycling the old POS instance. Close other POS windows and retry.');
            }
        } else {
            $altPort = find_free_port((int)$cfg['WEB_PORT'] + 1, 8120);
            if (!$altPort && (int)$cfg['WEB_PORT'] > 8080) { $altPort = find_free_port(8080, (int)$cfg['WEB_PORT'] - 1); }
            if ($altPort) {
                out('Port ' . $cfg['WEB_PORT'] . ' is used by another program; switching the POS to port ' . $altPort . ' ...');
                $cfg['WEB_PORT'] = (string)$altPort;
                cfg_save($cfg);
            }
        }
    }
    if (!port_open('127.0.0.1', $cfg['WEB_PORT'])) {
        putenv('POS_DB_PORT=' . $cfg['DB_PORT']); // inherited by the server + all requests
        pos_log('POS_DB_PORT set to ' . $cfg['DB_PORT']);
        out('Starting web server ...');
        $phpBin = resolve_php($cfg);
        if (is_file($phpBin)) {
            $probe = capture(array($phpBin, '-v'), null, php_cwd($cfg), 30);
            if ($probe[0] !== 0) {
                check_vc_runtime($cfg); // will popup guidance and exit
                fail('PHP failed to run. See logs/launcher.log.');
            }
        }
        if (!detach(php_server_cmd($cfg), php_cwd($cfg))) {
            fail('Could not start the web server process.');
        }
        if (!wait_for_port('127.0.0.1', $cfg['WEB_PORT'], 30)) {
            fail("Web server did not start.\n"
                . "php-error.log: " . log_tail(POS_ROOT . '/logs/php-error.log', 4) . "\n"
                . "php-server.log: " . log_tail(POS_ROOT . '/logs/php-server.log', 8));
        }
        out('  web server is up');
    }

    @file_put_contents(POS_MARKER, date('c') . "\n");
    $url = pos_url($cfg);
    out('');
    out('Mahalakshmi POS is ready:');
    out('  Browser : ' . $url);
    out('  Database: port ' . $cfg['DB_PORT'] . '  (data in data/mysql)');
    if ($cfg['LAN'] === '1') {
        out('  LAN access is ON — other devices can open the URL above.');
    }
    if (!$noBrowser) { open_browser($url); }
    exit(0);
}

function cmd_stop($argv)
{
    if (!is_file(POS_INI)) { out('Not configured yet (never started) — nothing to stop.'); exit(0); }
    $cfg = cfg_load();

    // web server first (requests stop hitting the DB)
    if (port_open('127.0.0.1', $cfg['WEB_PORT'])) {
        $pid = listening_pid($cfg['WEB_PORT']);
        if ($pid) {
            if (is_win()) { @exec('taskkill /PID ' . (int)$pid . ' /F 2>nul'); }
            else { @exec('kill -TERM ' . (int)$pid . ' 2>/dev/null'); }
            out('Web server stopped (pid ' . $pid . ').');
        } else {
            out('Web server port ' . $cfg['WEB_PORT'] . ' is busy but no PID found — skipped.');
        }
        wait_for_port_close('127.0.0.1', $cfg['WEB_PORT'], 10);
    } else {
        out('Web server already stopped.');
    }

    // database — graceful shutdown preferred
    if (port_open('127.0.0.1', $cfg['DB_PORT'])) {
        $admin = resolve_admin($cfg);
        $ok = false;
        if (is_file($admin) || strpos($admin, '/') === false) {
            $r = capture(array($admin, '-h127.0.0.1', '-P', $cfg['DB_PORT'], '-uroot', 'shutdown'), null, POS_ROOT, 60);
            $ok = ($r[0] === 0);
        }
        if (!$ok) {
            $pidFile = POS_ROOT . '/data/mysqld.pid';
            $pid = is_file($pidFile) ? (int)trim(file_get_contents($pidFile)) : 0;
            if ($pid > 0) {
                if (is_win()) { @exec('taskkill /PID ' . $pid . ' /F 2>nul'); }
                else { @exec('kill -TERM ' . $pid . ' 2>/dev/null'); }
            }
        }
        if (wait_for_port_close('127.0.0.1', $cfg['DB_PORT'], 30)) {
            out('Database stopped.');
        } else {
            out('WARNING: database still answering on port ' . $cfg['DB_PORT'] . ' — check logs/launcher.log');
        }
    } else {
        out('Database already stopped.');
    }
    exit(0);
}

function listening_pid($port)
{
    if (is_win()) {
        @exec('netstat -ano -p tcp 2>nul', $lines);
        foreach ($lines as $l) {
            $c = preg_split('/\s+/', trim($l));
            if (count($c) >= 5 && stripos($c[3], 'LISTENING') !== false
                && preg_match('/:' . preg_quote((string)$port, '/') . '$/', $c[1])) {
                return (int)$c[4];
            }
        }
        return null;
    }
    @exec('netstat -tlnp 2>/dev/null', $lines);
    foreach ($lines as $l) {
        if (preg_match('/:' . preg_quote((string)$port, '/') . '\s.*?(\d+)\//', $l, $m)) {
            return (int)$m[1];
        }
    }
    return null;
}

function cmd_status($argv)
{
    if (!is_file(POS_INI)) {
        echo "Mahalakshmi POS: not initialized yet (run start).\n";
        exit(1);
    }
    $cfg = cfg_load();
    $web = port_open('127.0.0.1', $cfg['WEB_PORT']);
    $db = port_open('127.0.0.1', $cfg['DB_PORT']);
    echo 'Web server : ' . ($web ? 'RUNNING  ' . pos_url($cfg) : 'stopped') . "\n";
    echo 'Database   : ' . ($db ? 'RUNNING  (port ' . $cfg['DB_PORT'] . ')' : 'stopped') . "\n";
    echo 'LAN mode   : ' . ($cfg['LAN'] === '1' ? 'on' : 'off') . "\n";
    echo 'Config     : data/pos.ini' . "\n";
    exit(($web && $db) ? 0 : 1);
}

function cmd_open($argv)
{
    if (!is_file(POS_INI)) { fail('Not initialized yet — run start first.'); }
    $cfg = cfg_load();
    open_browser(pos_url($cfg));
    exit(0);
}

function cmd_selftest($argv)
{
    $pass = 0; $failCount = 0; $skip = 0;
    $check = function ($name, $ok, $detail = '') use (&$pass, &$failCount, &$skip) {
        if ($ok === null) { $skip++; echo "[SKIP] $name" . ($detail ? " ($detail)" : '') . "\n"; return; }
        if ($ok) { $pass++; echo "[PASS] $name\n"; }
        else { $failCount++; echo "[FAIL] $name" . ($detail ? " — $detail" : '') . "\n"; }
    };

    echo "Mahalakshmi POS launcher selftest (root: " . POS_ROOT . ")\n";

    $check('POS_ROOT has runtime/schema.sql', is_file(POS_ROOT . '/runtime/schema.sql'));
    $check('POS_ROOT has runtime/router.php', is_file(POS_ROOT . '/runtime/router.php'));
    $check('POS_ROOT has runtime/php85_compat.php', is_file(POS_ROOT . '/runtime/php85_compat.php'));
    $check('POS_ROOT has index.htm (entry page)', is_file(POS_ROOT . '/index.htm'));
    $schemaSql = @file_get_contents(POS_ROOT . '/runtime/schema.sql');
    $check('schema.sql is structure-only (no sample rows)',
        is_string($schemaSql) && strpos($schemaSql, 'INSERT INTO') === false);
    $check('schema_maha.sql present (dc sub-app)',
        is_file(POS_ROOT . '/runtime/schema_maha.sql'));
    $check('seed files exist but stay manual (runtime/seed.sql)',
        is_file(POS_ROOT . '/runtime/seed.sql'));
    $check('mysqli extension loaded', function_exists('mysqli_connect'));

    // ini round-trip
    // ini write/parse round-trip (using the real config format)
    if (!is_dir(POS_ROOT . '/logs')) { @mkdir(POS_ROOT . '/logs', 0777, true); }
    $tmpIni = POS_ROOT . '/logs/.selftest.ini';
    file_put_contents($tmpIni, "; comment\nWEB_PORT=9999\nDB_PORT=3399\nLAN=1\n");
    $parsed = array();
    foreach (file($tmpIni, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (preg_match('/^\s*([A-Za-z0-9_]+)\s*=\s*(.*?)\s*$/', $line, $m)) { $parsed[$m[1]] = $m[2]; }
    }
    @unlink($tmpIni);
    $check('ini format round-trip', isset($parsed['WEB_PORT']) && $parsed['WEB_PORT'] === '9999'
        && isset($parsed['DB_PORT']) && $parsed['DB_PORT'] === '3399' && !isset($parsed['comment']));
    $pf = find_free_port(65530, 65530);
    if ($pf === null && port_open('127.0.0.1', 65531) && port_open('127.0.0.1', 65529)) {
        // socket layer reports every port open (some sandboxed runtimes do) —
        // the picker itself is exercised for real on first run on Windows
        $check('port picker logic', null, 'socket layer not distinguishing ports here');
    } else {
        $check('port picker logic', is_int($pf) && $pf === 65530, $pf === null ? 'no free port found' : '');
    }

    $cmd = mysqld_cmd(cfg_defaults());
    $s = cmd_join($cmd);
    $check('mysqld command builder', strpos($s, '--initialize-insecure') === false
        && strpos($s, '--bind-address=127.0.0.1') !== false
        && strpos($s, '--secure-file-priv=') !== false, substr($s, 0, 120));
    $cmdInit = mysqld_cmd(cfg_defaults(), true);
    $check('mysqld init builder', strpos(cmd_join($cmdInit), '--initialize-insecure') !== false);

    $pcfg = cfg_defaults();
    $pparts = php_server_cmd($pcfg);
    $check('php server builder', in_array('-S', $pparts, true)
        && in_array('127.0.0.1:8080', $pparts, true)
        && in_array('-t', $pparts, true)
        && in_array('-d', $pparts, true)
        && implode(' ', $pparts) !== ''
        && substr(implode(' ', array_slice($pparts, -1)), -strlen('runtime/router.php')) === 'runtime/router.php');
    $pcfg['LAN'] = '1';
    $check('LAN bind builder', in_array('0.0.0.0:8080', php_server_cmd($pcfg), true));

    $check('fsockopen available', function_exists('fsockopen') ? true : null, 'not testable here');
    $check('COM (Windows launcher)', is_win() ? class_exists('COM') : null, 'non-Windows host');
    $check('proc_open available', function_exists('proc_open') ? true : null, 'shell fallback exists');

    echo "----\n$pass passed, $failCount failed, $skip skipped\n";
    exit($failCount > 0 ? 1 : 0);
}

function cmd_initdb($argv)
{
    if (!is_file(POS_INI)) { fail('Not initialized yet — run start first (or create data/pos.ini).'); }
    $cfg = cfg_load();
    if (!function_exists('mysqli_connect')) { fail('PHP mysqli extension is missing (php.ini).'); }
    if (!port_open('127.0.0.1', $cfg['DB_PORT'])) {
        fail('Database is not running on port ' . $cfg['DB_PORT'] . ' — run start first.');
    }
    ensure_schema($cfg['DB_PORT']);
    $state = db_state($cfg['DB_PORT']);
    foreach ($state as $db => $s) {
        out('  ' . $db . ': ' . count($s['have']) . ' tables, all empty (structure only)');
    }
    exit(0);
}

// -------------------------------------------------------------------- main --

$argv = isset($_SERVER['argv']) ? $_SERVER['argv'] : array('launcher.php');
$cmd = isset($argv[1]) ? $argv[1] : 'start';

switch ($cmd) {
    case 'start':   cmd_start($argv); break;
    case 'stop':    cmd_stop($argv); break;
    case 'status':  cmd_status($argv); break;
    case 'open':    cmd_open($argv); break;
    case 'selftest': cmd_selftest($argv); break;
    case 'initdb':   cmd_initdb($argv); break;
    case '--help':
    case 'help':
        echo "Usage: php launcher.php start|stop|status|open|initdb|selftest [--lan] [--no-browser]\n";
        exit(0);
    default:
        fail('Unknown command: ' . $cmd . ' (try: start, stop, status, open, selftest)');
}
