<?php
/**
 * cardio12 — PHP 8.x runtime compatibility shims.
 *
 * The application was generated for PHP 5.x. This prepend file restores the
 * removed ext/mysql constants and functions so the unmodified app source runs
 * on modern PHP. Loaded via `php -d auto_prepend_file=...`; no app file is
 * touched.
 */

// --- mysqli error mode (PHP 8.1+ defaults to throwing exceptions) ----------
// The PHP 5-era app ignores mysqli_query() return values (e.g. the empty
// prod_2..8 stock UPDATEs in echo.php are allowed to fail silently).
// MYSQLI_REPORT_OFF restores the original return-false behaviour.
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

// --- ext/mysql constants (removed in PHP 7) --------------------------------
if (!defined('MYSQL_ASSOC')) {
	define('MYSQL_ASSOC', defined('MYSQLI_ASSOC') ? MYSQLI_ASSOC : 1);
}
if (!defined('MYSQL_NUM')) {
	define('MYSQL_NUM', defined('MYSQLI_NUM') ? MYSQLI_NUM : 2);
}
if (!defined('MYSQL_BOTH')) {
	define('MYSQL_BOTH', defined('MYSQLI_BOTH') ? MYSQLI_BOTH : 3);
}

// --- ext/mysql functions (removed in PHP 7), backed by mysqli --------------
if (!function_exists('mysql_connect')) {
	function __mysql_shim_conn($link = null)
	{
		return $link ? $link : (isset($GLOBALS['__mysql_shim_link']) ? $GLOBALS['__mysql_shim_link'] : null);
	}

	function mysql_connect($server = null, $username = null, $password = null, $new_link = false, $client_flags = 0)
	{
		$server = $server !== null ? $server : 'localhost';
		$port = 0;
		$envPort = getenv('POS_DB_PORT'); // set by packaging launcher (packaging/README.md)
		if ($envPort !== false && $envPort !== '') {
			$port = (int) $envPort;
		}
		if (strpos($server, ':') !== false) {
			$parts = explode(':', $server, 2);
			$server = $parts[0];
			if (isset($parts[1]) && $parts[1] !== '') {
				$port = (int) $parts[1];
			}
		}
		if ($port > 0) {
			if (strcasecmp($server, 'localhost') === 0) {
				$server = '127.0.0.1'; // explicit TCP so a non-default port is honored
			}
			$GLOBALS['__mysql_shim_link'] = @mysqli_connect(
				$server,
				$username !== null ? $username : '',
				$password !== null ? $password : '',
				'',
				$port
			);
		} else {
			$GLOBALS['__mysql_shim_link'] = @mysqli_connect(
				$server,
				$username !== null ? $username : '',
				$password !== null ? $password : ''
			);
		}
		return $GLOBALS['__mysql_shim_link'];
	}

	function mysql_select_db($database_name, $link_identifier = null)
	{
		$conn = __mysql_shim_conn($link_identifier);
		return $conn ? @mysqli_select_db($conn, $database_name) : false;
	}

	function mysql_query($query, $link_identifier = null)
	{
		$conn = __mysql_shim_conn($link_identifier);
		return $conn ? @mysqli_query($conn, $query) : false;
	}

	function mysql_fetch_assoc($result)
	{
		return $result ? mysqli_fetch_assoc($result) : false;
	}

	function mysql_fetch_array($result, $result_type = MYSQL_BOTH)
	{
		return $result ? mysqli_fetch_array($result, $result_type) : false;
	}

	function mysql_fetch_row($result)
	{
		return $result ? mysqli_fetch_row($result) : false;
	}

	function mysql_fetch_object($result)
	{
		return $result ? mysqli_fetch_object($result) : false;
	}

	function mysql_num_rows($result)
	{
		return $result ? mysqli_num_rows($result) : 0;
	}

	function mysql_num_fields($result)
	{
		return $result ? mysqli_num_fields($result) : 0;
	}

	function mysql_error($link_identifier = null)
	{
		$conn = __mysql_shim_conn($link_identifier);
		return $conn ? mysqli_error($conn) : mysqli_connect_error();
	}

	function mysql_errno($link_identifier = null)
	{
		$conn = __mysql_shim_conn($link_identifier);
		return $conn ? mysqli_errno($conn) : mysqli_connect_errno();
	}

	function mysql_real_escape_string($unescaped_string, $link_identifier = null)
	{
		$conn = __mysql_shim_conn($link_identifier);
		return $conn ? mysqli_real_escape_string($conn, $unescaped_string) : addslashes($unescaped_string);
	}

	function mysql_escape_string($unescaped_string)
	{
		return addslashes($unescaped_string);
	}

	function mysql_result($result, $row, $field = 0)
	{
		if (!$result) {
			return false;
		}
		mysqli_data_seek($result, $row);
		$data = mysqli_fetch_array($result, MYSQLI_BOTH);
		return $data === null || $data === false ? false : $data[$field];
	}

	function mysql_close($link_identifier = null)
	{
		$conn = __mysql_shim_conn($link_identifier);
		if ($conn) {
			return mysqli_close($conn);
		}
		return false;
	}

	function mysql_get_client_info()
	{
		return mysqli_get_client_info();
	}
}

// --- Removed language constructs / functions --------------------------------
if (!function_exists('each')) {
	function each(&$array)
	{
		$key = key($array);
		if ($key === null) {
			return false;
		}
		$value = current($array);
		next($array);
		return array(1 => $value, 'value' => $value, 0 => $key, 'key' => $key);
	}
}

if (!function_exists('create_function')) {
	function create_function($args, $code)
	{
		return eval('return function(' . $args . ') {' . $code . '};');
	}
}

if (!function_exists('get_magic_quotes_gpc')) {
	function get_magic_quotes_gpc()
	{
		return 0;
	}
}

if (!function_exists('get_magic_quotes_runtime')) {
	function get_magic_quotes_runtime()
	{
		return 0;
	}
}

/**
 * Safety net: on PHP 8, fetching from a failed query result throws TypeError
 * (mysqli_fetch_*(): Argument #1 must be mysqli_result, false given) which would
 * surface as a blank HTTP 500. Convert uncaught mysqli TypeErrors into a logged,
 * visible message instead - never silent: full detail goes to logs/php-error.log.
 */
set_exception_handler(function ($e) {
    if ($e instanceof TypeError && strpos($e->getMessage(), 'mysqli_') !== false) {
        error_log('Uncaught mysqli TypeError: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=utf-8');
        }
        echo "Database error: " . $e->getMessage() . PHP_EOL
             . "Full details: logs" . DIRECTORY_SEPARATOR . "php-error.log" . PHP_EOL;
        exit;
    }
    restore_exception_handler();
    throw $e;
});


// ---- fatal-context logger (permanent diagnostics: never silent, spec 9/10) ----
// Some failures carry no file/line (e.g. "Maximum call stack ... in Unknown on
// line 0"). Capture whatever IS available when they happen - message, type,
// PHP version, session id and a type-map of $_SESSION keys (an object hiding
// in the session would explain a serialize recursion at shutdown) - into
// logs/fatal-context.log so one screenshot of that file identifies the cause.
register_shutdown_function(function () {
	$err = error_get_last();
	if (!$err || !in_array($err["type"], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR))) {
		return;
	}
	$root = dirname(__DIR__);
	$sessMap = "-";
	if (isset($_SESSION) && is_array($_SESSION)) {
		$parts = array();
		foreach ($_SESSION as $k => $v) {
			$t = is_object($v) ? ("obj:" . get_class($v)) : (is_array($v) ? ("arr" . count($v)) : gettype($v));
			$parts[] = $k . "=" . $t;
			if (count($parts) >= 24) {
				break;
			}
		}
		$sessMap = implode(",", $parts);
	}
	$line = date("Y-m-d H:i:s")
		. " type=" . $err["type"]
		. " msg=" . str_replace(array("\r", "\n"), " ", substr($err["message"], 0, 500))
		. " at " . $err["file"] . ":" . $err["line"]
		. " php=" . PHP_VERSION
		. " sid=" . (function_exists("session_id") ? (string)@session_id() : "-")
		. " sess=[" . $sessMap . "]\n";
	@file_put_contents($root . "/logs/fatal-context.log", $line, FILE_APPEND);
});
