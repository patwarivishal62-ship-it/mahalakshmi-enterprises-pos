<#
 Mahalakshmi POS - Windows build script (run on any Windows PC with internet).

   powershell -ExecutionPolicy Bypass -File packaging\build.ps1
   powershell -ExecutionPolicy Bypass -File packaging\build.ps1 -PortableOnly
   powershell -ExecutionPolicy Bypass -File packaging\build.ps1 -Version 1.1.0

 What it does:
   1. downloads portable PHP 8.3 (NTS x64) + MySQL 5.7 (winx64) + VC++ runtimes
   2. stages the app + runtimes + launcher into build\stage\MahalakshmiPOS
   3. compiles MahalakshmiPOS-Setup-<version>.exe with Inno Setup (if present)
      and/or a portable zip

 Output: packaging\build\dist\
#>
param(
    [string]$Version = "1.0.0",
    [switch]$PortableOnly,
    [switch]$SkipDownloads,
    [string]$PhpUrl = "",
    [string]$MysqlUrl = ""
)

$ErrorActionPreference = "Stop"

# Surface failures as GitHub Actions annotations (readable via API) so CI
# errors do not live only in the raw log stream.
trap {
    Write-Host ("::error::BUILD FAILED: " + ($_.Exception.Message -replace "\s+", " "))
    Write-Host "::error::At: $($_.InvocationInfo.PositionMessage -replace "\s+", " ")"
    exit 1
}
$pkg  = $PSScriptRoot
$repo = Split-Path -Parent $pkg
$build = Join-Path $pkg "build"
$cache = Join-Path $build "cache"
$stage = Join-Path $build "stage\MahalakshmiPOS"
$dist  = Join-Path $build "dist"

New-Item -ItemType Directory -Force -Path $cache, $stage, $dist | Out-Null
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12

function Say([string]$m) { Write-Host "==> $m" -ForegroundColor Cyan; Write-Host "::notice::STAGE: $m" }
function Warn([string]$m) {
    Write-Host "    WARNING: $m" -ForegroundColor Yellow
    Write-Host ("::warning::" + ($m -replace "\s+", " "))
}

function Fetch([string]$url, [string]$dest) {
    if ((Test-Path $dest) -and $SkipDownloads) { Write-Host "    cached: $(Split-Path $dest -Leaf)"; return }
    Write-Host "    downloading $url"
    $tmp = "$dest.download"
    Invoke-WebRequest -Uri $url -OutFile $tmp -UseBasicParsing -MaximumRedirection 8
    Move-Item -Force $tmp $dest
}

function FetchFirst([string[]]$urls, [string]$dest) {
    $fails = @()
    foreach ($u in $urls) {
        try {
            Fetch $u $dest
            if ($fails.Count -gt 0) { Warn "skipped $($fails.Count) dead URL(s) before success: $($fails -join ' | ')" }
            return
        } catch { $fails += $u }
    }
    Warn "all $($urls.Count) URLs failed: $($fails -join ' | ')"
    throw "Could not download any of:`n  $($urls -join "`n  ")`nUse -PhpUrl/-MysqlUrl to supply a working URL."
}

# ---------------------------------------------------------------- PHP -------
Say "PHP runtime"
$phpZip = Join-Path $cache "php-win-x64-nts.zip"
if (-not $SkipDownloads -or -not (Test-Path $phpZip)) {
    if ($PhpUrl -ne "") {
        Fetch $PhpUrl $phpZip
    } else {
        $names = @()
        $nameUrl = @{}
        foreach ($srcUrl in @(
            "https://windows.php.net/downloads/releases/releases.json",
            "https://windows.php.net/download/",
            "https://windows.php.net/downloads/releases/",
            "https://windows.php.net/downloads/releases/archives/"
        )) {
            try {
                $r = Invoke-WebRequest $srcUrl -UseBasicParsing -MaximumRedirection 8
                $body = [string]$r.Content
                $found = @()
                foreach ($m in [regex]::Matches($body, '(?i)php-[\d.]+-[^"<>\s]*x64[^"<>\s]*\.zip')) { $found += $m.Value }
                $prefix = if ($srcUrl -match 'archives') { "https://windows.php.net/downloads/releases/archives/" } else { "https://windows.php.net/downloads/releases/" }
                foreach ($n in ($found | Select-Object -Unique)) {
                    if (-not $nameUrl.ContainsKey($n)) { $nameUrl[$n] = $prefix + $n; $names += $n }
                }
                $preview = ($body -replace '\s+', ' ')
                if ($preview.Length -gt 260) { $preview = $preview.Substring(0, 260) }
                Write-Host "    INDEX $srcUrl status=$($r.StatusCode) zips=$($found.Count) head=$preview"
                # no break: the union of all sources is needed so the 8.5 pin can see archives
            } catch { Warn "PHP index $srcUrl : $($_.Exception.Message)" }
        }
        $names = @($names | Sort-Object -Unique)
        Write-Host "::notice::PHP index discovery ($($nameUrl.Count) zips; 8.x: $((@($names | Where-Object { $_ -match '^php-8\.' }) | Select-Object -Last 24) -join ', '))"
        # php/php-src#24609: x86/ILP32 PHP builds reject OK packets (SET NAMES etc.)
        # -> every later query fails "commands out of sync" -> app-wide HTTP 500.
        # Only ever ship x64 NTS. Fail loudly rather than ship x86.
        # PIN to the 8.5.x family: every app/launcher validation in this project
        # ran on PHP 8.5.13 - never ship an untested newer major to users.
        $good = @($names | Where-Object { $_ -match '(?i)-nts-win32.*-x64\.zip$' -or $_ -match '(?i)-x64-nts\.zip$' })
        $pinned = @($good | Where-Object { $_ -match '(?i)^php-8\.5\.\d+' })
        $anyX64 = @($names | Where-Object { $_ -match '(?i)-x64' })
        $candidates = @()
        if ($pinned.Count -gt 0) {
            $pinned = @($pinned | Sort-Object -Descending { [version]([regex]::Match($_, 'php-(\d+\.\d+\.\d+)').Groups[1].Value) })
            $candidates += $nameUrl[$pinned[0]]
            Write-Host "    PHP pin: $($pinned[0]) (validated 8.5.x x64-nts family)"
        } else {
            # Live index has no 8.5.x (superseded): fetch the exact validated build from archives first.
            $candidates += "https://windows.php.net/downloads/releases/archives/php-8.5.13-nts-Win32-vs16-x64.zip"
            Warn "PHP: live index has no 8.5.x; pinning archives/php-8.5.13 (validated build) before any newer version"
        }
        if ($good.Count -eq 0 -and $anyX64.Count -eq 0) {
            throw "PHP discovery found NO x64 zip (candidates: $($names -join ', ')). Refusing to ship x86 PHP: 32-bit mysqlnd breaks all queries (php-src#24609)."
        }
        # STRICT: 8.5.x ONLY. Never append newer/older builds as fallbacks -
        # a silent fallback shipped PHP 8.6.0 once and broke every list page
        # with a stack-limit fatal on Windows. If 8.5.x cannot be downloaded,
        # fail the build instead of shipping an unvalidated runtime.
        $candidates = @($candidates | Where-Object { $_ } | Select-Object -Unique)
        $phpChosen = $null
        foreach ($pu in $candidates) {
            try { Fetch $pu $phpZip; $phpChosen = $pu; break } catch { Warn "PHP pin fetch failed: $pu ($($_.Exception.Message))" }
        }
        if (-not $phpChosen -or $phpChosen -notmatch '(?i)php-8\.5\.') {
            throw "PHP 8.5.x pin could not be downloaded (tried: $($candidates -join ', ')). Refusing to fall back to any other PHP version."
        }
        Write-Host "    PHP downloaded (strict pin): $phpChosen"
    }
}
$phpDir = Join-Path $stage "runtime\php"
if (Test-Path $phpDir) { Remove-Item $phpDir -Recurse -Force }
Expand-Archive -Path $phpZip -DestinationPath $phpDir -Force
if (-not (Test-Path (Join-Path $phpDir "php.exe"))) { throw "php.exe missing after extraction" }

# php.ini: the app needs mysqli + masked deprecations (same as the original XAMPP setup)
$ini = @"
extension_dir = "ext"
extension = mysqli
extension = pdo_mysql
error_reporting = E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED
display_errors = Off
log_errors = On
output_buffering = 4096
date.timezone = Asia/Kolkata
session.save_path = data/sessions
session.use_strict_mode = 1
memory_limit = 256M
max_execution_time = 120
"@
Set-Content -Path (Join-Path $phpDir "php.ini") -Value $ini -Encoding ASCII
if (Test-Path (Join-Path $phpDir "ext\php_com_dotnet.dll")) {
    Add-Content -Path (Join-Path $phpDir "php.ini") -Value "extension = com_dotnet" -Encoding ASCII
    Write-Host "    php.ini: com_dotnet enabled (COM available for hidden spawns)"
}
Write-Host "    php.ini written (mysqli enabled)"

# --------------------------------------------------------------- MySQL ------
Say "MySQL database"
$mysqlZip = Join-Path $cache "mysql-winx64.zip"
if (-not $SkipDownloads -or -not (Test-Path $mysqlZip)) {
    if ($MysqlUrl -ne "") {
        Fetch $MysqlUrl $mysqlZip
    } else {
        # MySQL 8.0 first: needs only the VC++140 DLLs already staged next to PHP
        # (all official VS2013 installers are dead, so 5.7 cannot be repaired).
        $mUrls = @()
        foreach ($v in @(60,59,58,57,56,55,54,53,52,51,50,49,48,47,46,45,44,43,42,41,40,39,38,37,36,35)) {
            $mUrls += "https://cdn.mysql.com/Downloads/MySQL-8.0/mysql-8.0.$v-winx64.zip"
        }
        $mUrls += @(
            "https://downloads.mysql.com/archives/get/p/23/file/mysql-5.7.44-winx64.zip",
            "https://cdn.mysql.com/Downloads/MySQL-5.7/mysql-5.7.44-winx64.zip",
            "https://downloads.mysql.com/get/mysql-5.7.44-winx64.zip"
        )
        $mFails = @()
        $gotMysql = $false
        foreach ($u in $mUrls) {
            try {
                Fetch $u $mysqlZip
                $zlen = (Get-Item $mysqlZip).Length
                if ($zlen -lt 50MB) {
                    Remove-Item $mysqlZip -Force
                    $mFails += "$u (only $zlen bytes)"
                    continue
                }
                $gotMysql = $true
                if ($mFails.Count -gt 0) { Warn "skipped $($mFails.Count) dead MySQL URL(s) before success" }
                break
            } catch { $mFails += $u }
        }
        if (-not $gotMysql) {
            Warn "MySQL download failed for all $($mUrls.Count) URLs"
            throw "Could not download MySQL from any of the $($mUrls.Count) configured URLs"
        }
    }
}
$mysqlTmp = Join-Path $build "mysql-extract"
if (Test-Path $mysqlTmp) { Remove-Item $mysqlTmp -Recurse -Force }
Expand-Archive -Path $mysqlZip -DestinationPath $mysqlTmp -Force
$inner = Get-ChildItem $mysqlTmp -Directory | Select-Object -First 1
if (-not $inner) { $inner = Get-Item $mysqlTmp }
$mysqlDir = Join-Path $stage "runtime\mysql"
if (Test-Path $mysqlDir) { Remove-Item $mysqlDir -Recurse -Force }
New-Item -ItemType Directory -Force -Path $mysqlDir | Out-Null
Get-ChildItem $inner.FullName | Move-Item -Destination $mysqlDir -Force
Remove-Item $mysqlTmp -Recurse -Force
$mysqldExe = Join-Path $mysqlDir "bin\mysqld.exe"
if (-not (Test-Path $mysqldExe)) { throw "mysqld.exe missing after extraction" }
$GotMySql8 = $false
$verOut = ""
try { $verOut = (& $mysqldExe --version 2>&1 | Out-String) } catch { $verOut = "" }
if ($verOut -match "8\.0\.") { $GotMySql8 = $true }
Write-Host "    mysqld: $((($verOut -replace '\s+', ' ').Trim()))"
if ($GotMySql8) { Write-Host "    MySQL 8.0 selected - no VC++2013 runtime required" }
Write-Host "    MySQL staged"

# ----------------------------------------------------- VC++ runtimes (nice) --
Say "VC++ runtime installers (validated)"
$redistDir = Join-Path $stage "runtime\redist"
New-Item -ItemType Directory -Force -Path $redistDir | Out-Null

function Test-ExeFile([string]$path) {
    if (-not (Test-Path $path)) { return $false }
    $fs = [System.IO.File]::OpenRead($path)
    try {
        $b0 = $fs.ReadByte(); $b1 = $fs.ReadByte()
        $len = $fs.Length
    } finally { $fs.Close() }
    # MZ header + plausible size (an HTML error page saved as .exe has no MZ)
    return ($b0 -eq 0x4D -and $b1 -eq 0x5A -and $len -gt 500KB)
}

function Test-MicrosoftSigned([string]$path) {
    try {
        $sig = Get-AuthenticodeSignature $path
        if ($sig.Status -ne "Valid") { return $false }
        return ($sig.SignerCertificate.Subject -like "*Microsoft*")
    } catch { return $false }
}

function FetchExeFirst([string[]]$urls, [string]$dest, [string]$label) {
    foreach ($u in $urls) {
        try {
            Fetch $u $dest
            if (Test-ExeFile $dest) {
                Write-Host "::notice::$label OK from $u size=$((Get-Item $dest).Length) bytes"
                return $true
            }
            Remove-Item $dest -Force
            Warn "$label downloaded file is not a valid exe (probably an HTML page): $u"
        } catch { Warn "$label failed: $u ($($_.Exception.Message))" }
    }
    Warn "$($label): no valid download source worked"
    return $false
}

$uNew = @("https://aka.ms/vs/17/release/vc_redist.x64.exe")
$okNew = FetchExeFirst $uNew (Join-Path $redistDir "vc_redist.x64.exe") "VC2015-2022 redist"
$u13 = @(
    "https://download.microsoft.com/download/C/6/D/C6D0FD4B-0383-437D-8A2E-6E1B5E5CD4C8/vcredist_x64.exe",
    "https://download.microsoft.com/download/6/A/A/6AA4EDFF-645B-48C5-81CD-186E52372FDE/vcredist_x64.exe",
    "https://aka.ms/vs/12/release/vc_redist.x64.exe"
)
$ok13 = FetchExeFirst $u13 (Join-Path $redistDir "vcredist_x64_2013.exe") "VC2013 redist"

# --- app-local VC++ runtime DLLs ---------------------------------------------
# PHP needs vcruntime140.dll(+_1); MySQL 5.7 needs vcruntime120.dll+msvcp120.dll.
# All official VS2013 installer URLs are dead now, so ship the DLLs next to the
# exes (standard app-local deployment): no system install, no popup, no drama.
Say "App-local VC++ runtime DLLs"
$sys32 = Join-Path $env:SystemRoot "System32"
$mysqlBin = Join-Path $mysqlDir "bin"
$needDlls = @(
    @{ dll = "vcruntime140.dll";   to = $phpDir },
    @{ dll = "vcruntime140_1.dll"; to = $phpDir },
    @{ dll = "msvcp140.dll";       to = $mysqlBin },
    @{ dll = "vcruntime140.dll";   to = $mysqlBin },
    @{ dll = "vcruntime140_1.dll"; to = $mysqlBin }
)
if (-not $GotMySql8) {
    $needDlls += @{ dll = "vcruntime120.dll"; to = $mysqlBin }
    $needDlls += @{ dll = "msvcp120.dll";     to = $mysqlBin }
}
$missingLocal = @()
$copiedDlls = @()
foreach ($item in $needDlls) {
    $destDll = Join-Path $item.to $item.dll
    if (Test-Path $destDll) { continue }
    $srcDll = Join-Path $sys32 $item.dll
    if (Test-Path $srcDll) {
        Copy-Item $srcDll $destDll -Force
        $copiedDlls += $item.dll
    } else {
        $missingLocal += $item.dll
        Warn "cannot provide app-local $($item.dll) - not present on runner either"
    }
}
if ($copiedDlls.Count -gt 0) { Write-Host "::notice::app-local DLLs staged from System32: (($copiedDlls | Sort-Object -Unique) -join ', ')" }
# --- vcruntime120 hunt (MySQL 5.7): WinSxS, then package feeds --------------
$hLocal120 = Join-Path $mysqlBin "vcruntime120.dll"
if ((-not $GotMySql8) -and (-not (Test-Path $hLocal120))) {
    $hWinSxS = Join-Path $env:SystemRoot "WinSxS"
    $hCand = Get-ChildItem -Path $hWinSxS -Directory -Filter "amd64_microsoft.vcruntime120*" -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($hCand) {
        $hDllPath = Join-Path $hCand.FullName "vcruntime120.dll"
        if (Test-Path $hDllPath) {
            Copy-Item $hDllPath $hLocal120 -Force
            Write-Host "::notice::app-local vcruntime120.dll copied from WinSxS"
        }
    }
}
if ((-not $GotMySql8) -and (-not (Test-Path $hLocal120))) {
    $hFeeds = @(
        "https://community.chocolatey.org/api/v2/package/vcredist120",
        "https://community.chocolatey.org/api/v2/package/vcredist2013",
        "https://www.nuget.org/api/v2/package/vcredist120",
        "https://www.nuget.org/api/v2/package/vcredist2013"
    )
    $hDir = Join-Path $build "vcredist120-pkg"
    foreach ($hFeed in $hFeeds) {
        $hPkg = Join-Path $build "vcredist120.nupkg"
        try { Fetch $hFeed $hPkg } catch { Warn "120 feed failed: $hFeed ($($_.Exception.Message))"; continue }
        if (Test-Path $hDir) { Remove-Item $hDir -Recurse -Force }
        New-Item -ItemType Directory -Force -Path $hDir | Out-Null
        $hZip = Join-Path $build "vcredist120.zip"
        Copy-Item $hPkg $hZip -Force
        try { Expand-Archive -Path $hZip -DestinationPath $hDir -Force } catch { Warn "cannot unzip $hFeed"; continue }
        $d1 = Get-ChildItem $hDir -Recurse -Filter "vcruntime120.dll" -ErrorAction SilentlyContinue | Select-Object -First 1
        $xe = Get-ChildItem $hDir -Recurse -Filter "*redist*x64*.exe" -ErrorAction SilentlyContinue | Select-Object -First 1
        if ($d1) {
            if (Test-MicrosoftSigned $d1.FullName) {
                Copy-Item $d1.FullName $hLocal120 -Force
                Write-Host "::notice::app-local vcruntime120.dll from $hFeed (Microsoft-signed)"
                break
            } else { Warn "vcruntime120.dll from $hFeed is not Microsoft-signed - discarded" }
        } elseif ($xe) {
            if ((Test-ExeFile $xe.FullName) -and (Test-MicrosoftSigned $xe.FullName)) {
                Copy-Item $xe.FullName (Join-Path $redistDir "vcredist_x64_2013.exe") -Force
                Write-Host "::notice::VS2013 installer obtained from $hFeed (validated)"
                break
            } else { Warn "installer from $hFeed failed validation - discarded" }
        } else { Warn "no DLL or installer inside $hFeed" }
    }
}
# a system installer in redist/ also satisfies the requirement (launcher runs it)
if (-not (Test-Path $hLocal120) -and (Test-Path (Join-Path $redistDir "vcredist_x64_2013.exe"))) {
    $missingLocal = @($missingLocal | Where-Object { $_ -ne "vcruntime120.dll" })
}

if ($missingLocal.Count -gt 0) {
    Warn "missing app-local DLLs: $($missingLocal -join ', ') - launcher will show guidance"
} else {
    Write-Host "::notice::all app-local runtime DLLs in place - no system install needed"
}

# ------------------------------------------- schema smoke test (CI truth) ---
# Load the shipped schema files into the shipped MySQL build (8.0 compatibility)
# so any DDL problem surfaces here as an annotation instead of on the user's PC.
Write-Host "==> MySQL schema smoke test"
$smData = Join-Path $build "smoke-data"
if (Test-Path $smData) { Remove-Item $smData -Recurse -Force }
$smInitOut = Join-Path $build "smoke-init.out"
$smInitErr = Join-Path $build "smoke-init.err"
$smInit = Start-Process -FilePath $mysqldExe -ArgumentList @("--initialize-insecure", "--datadir=$smData", "--basedir=$mysqlDir") -Wait -PassThru -WindowStyle Hidden -RedirectStandardOutput $smInitOut -RedirectStandardError $smInitErr
if ($smInit.ExitCode -ne 0) {
    $smTail = ""
    if (Test-Path $smInitErr) { $smTail = ((Get-Content $smInitErr -Tail 5) -join " | ") }
    throw "smoke: mysqld --initialize failed (exit $($smInit.ExitCode)): $smTail"
}
$smPort = 3399
$smServer = Start-Process -FilePath $mysqldExe -ArgumentList @(
    "--datadir=$smData", "--basedir=$mysqlDir", "--port=$smPort",
    "--bind-address=127.0.0.1", "--socket=$(Join-Path $build 'smoke.sock')",
    "--pid-file=$(Join-Path $build 'smoke.pid')",
    "--log-error=$(Join-Path $build 'smoke.err')",
    "--sql-mode=NO_ENGINE_SUBSTITUTION", "--secure-file-priv="
) -PassThru -WindowStyle Hidden
$smUp = $false
for ($smI = 0; $smI -lt 60; $smI++) {
    Start-Sleep -Seconds 1
    try {
        $smTc = New-Object Net.Sockets.TcpClient
        $smTc.Connect("127.0.0.1", $smPort)
        $smTc.Close()
        $smUp = $true
        break
    } catch { }
}
if (-not $smUp) {
    $smTail = ""
    $smErrLog = Join-Path $build "smoke.err"
    if (Test-Path $smErrLog) { $smTail = ((Get-Content $smErrLog -Tail 5) -join " | ") }
    try { Stop-Process -Id $smServer.Id -Force -ErrorAction SilentlyContinue } catch { }
    throw "smoke: mysqld did not open port $($smPort): $smTail"
}
$smFail = $false
$mysqlCli = Join-Path $mysqlDir "bin\mysql.exe"
foreach ($smSf in @("runtime\schema.sql", "runtime\schema_maha.sql")) {
    $smSql = Join-Path $stage $smSf
    if (-not (Test-Path $smSql)) { $smSql = Join-Path (Split-Path $PSScriptRoot -Parent) $smSf }
    $ErrorActionPreference = "Continue"
    $smOut = & $mysqlCli "-uroot" "-h127.0.0.1" "-P$smPort" -e "source $($smSql -replace '\\','/')" 2>&1 | Out-String
    $smCode = $LASTEXITCODE
    $ErrorActionPreference = "Stop"
    if ($smCode -ne 0) {
        Write-Host "::error::SCHEMA SMOKE FAILED ($smSf): $($smOut.Trim())"
        $smFail = $true
    }
}
$ErrorActionPreference = "Continue"
$smCountsRaw = (& $mysqlCli "-uroot" "-h127.0.0.1" "-P$smPort" -N -e "SELECT table_schema, COUNT(*) FROM information_schema.tables WHERE table_schema IN ('cardio','maha') GROUP BY table_schema" 2>&1 | Out-String)
$ErrorActionPreference = "Stop"
$smCounts = $smCountsRaw -replace '\s+', ' '
Write-Host "    table counts:$smCounts"
if ($smCounts -notmatch 'cardio 7' -or $smCounts -notmatch 'maha 6') {
    Write-Host "::error::SCHEMA SMOKE FAILED: expected cardio=7 maha=6, got:$smCounts"
    $smFail = $true
}
try { Stop-Process -Id $smServer.Id -Force -ErrorAction SilentlyContinue } catch { }
Start-Sleep -Seconds 2
if (Test-Path $smData) { Remove-Item $smData -Recurse -Force -ErrorAction SilentlyContinue }
if ($smFail) { throw "schema smoke test failed - see SCHEMA SMOKE annotations" }
Write-Host "    schema smoke OK: shipped schema loads on shipped MySQL (cardio 7 / maha 6)"

# ----------------------------------------------------------- app payload ----
Say "Staging application files (from git working tree)"
$exDirs = @(".git", "packaging", "docs", "build", "node_modules", ".github")
$argList = @($repo, $stage, "/E", "/R:2", "/W:2", "/NFL", "/NDL", "/NJH", "/NJS", "/NP")
foreach ($d in $exDirs) { $argList += "/XD"; $argList += $d }
robocopy @argList | Out-Null
if ($LASTEXITCODE -ge 8) { throw "robocopy failed with code $LASTEXITCODE" }
Write-Host "    app files staged"

# launcher scripts -> bin\
$binDir = Join-Path $stage "bin"
New-Item -ItemType Directory -Force -Path $binDir | Out-Null
Copy-Item (Join-Path $pkg "runtime-scripts\*") $binDir -Force
Write-Host "    launcher staged (bin\)"

# hard check: the installer must contain the main application files
Say "Verifying package contents"
$required = @(
    "index.htm", "menu.php", "customers_list.php", "stock_list.php",
    "dc_list.php", "tax_invoice_list.php", "purchase_invoice_list.php",
    "tax_invoice\index.php", "purchase_invoice\index.php",
    "runtime\schema.sql", "runtime\schema_maha.sql", "runtime\seed_reference.sql", "runtime\seed_original.sql", "runtime\php85_compat.php", "runtime\router.php",
    "bin\launcher.php", "bin\start.bat", "bin\stop.bat", "bin\start-hidden.vbs",
    "include\dbcommon.php", "connections\ConnectionManager.php", "images",
    "runtime\php\php.exe", "runtime\mysql\bin\mysqld.exe"
)
$missingPkg = @()
foreach ($f in $required) {
    if (-not (Test-Path (Join-Path $stage $f))) { $missingPkg += $f }
}
if ($missingPkg.Count -gt 0) { throw "Package is missing required files: $($missingPkg -join ', ')" }
Write-Host "    Package verified - main application files present (entry: index.htm -> menu.php)"

# --------------- full-stack web smoke (staged app + shipped MySQL + PHP) ----
# Serve the staged application with the shipped PHP against the shipped MySQL
# (the exact Windows stack the user runs) and fail CI on any fatal error in a
# page response - recursion/stack failures must surface HERE, never on the PC.
Write-Host "==> Full-stack web smoke (staged app + shipped MySQL + shipped PHP)"
$fsFail = $false
$fsBad = @()
$fsData = Join-Path $build "fs-smoke-data"
if (Test-Path $fsData) { Remove-Item $fsData -Recurse -Force }
$fsInit = Start-Process -FilePath $mysqldExe -ArgumentList @("--initialize-insecure", "--datadir=$fsData", "--basedir=$mysqlDir") -Wait -PassThru -WindowStyle Hidden -RedirectStandardOutput (Join-Path $build "fs-init.out") -RedirectStandardError (Join-Path $build "fs-init.err")
if ($fsInit.ExitCode -ne 0) {
    $fsTail = ""
    if (Test-Path (Join-Path $build "fs-init.err")) { $fsTail = ((Get-Content (Join-Path $build "fs-init.err") -Tail 5) -join " | ") }
    throw "fs-smoke: mysqld --initialize failed (exit $($fsInit.ExitCode)): $fsTail"
}
$fsMyPort = 3401
$fsPhpPort = 3402
$fsServer = Start-Process -FilePath $mysqldExe -ArgumentList @(
    "--datadir=$fsData", "--basedir=$mysqlDir", "--port=$fsMyPort",
    "--bind-address=127.0.0.1", "--socket=$(Join-Path $build 'fs-smoke.sock')",
    "--pid-file=$(Join-Path $build 'fs-smoke.pid')",
    "--log-error=$(Join-Path $build 'fs-smoke.err')",
    "--sql-mode=NO_ENGINE_SUBSTITUTION", "--secure-file-priv="
) -PassThru -WindowStyle Hidden
$fsUp = $false
for ($i = 0; $i -lt 60; $i++) {
    try { $tc = New-Object Net.Sockets.TcpClient; $tc.Connect("127.0.0.1", $fsMyPort); $tc.Close(); $fsUp = $true; break } catch { Start-Sleep -Milliseconds 500 }
}
if (-not $fsUp) {
    try { Stop-Process -Id $fsServer.Id -Force -ErrorAction SilentlyContinue } catch { }
    throw "fs-smoke: mysqld did not come up on port $fsMyPort"
}
$ErrorActionPreference = "Continue"
foreach ($fsSf in @("runtime\schema.sql", "runtime\schema_maha.sql")) {
    $fsSql = Join-Path $stage $fsSf
    $fsOut = & (Join-Path $mysqlDir "bin\mysql.exe") "-uroot" "-h127.0.0.1" "-P$fsMyPort" -e "source $($fsSql -replace '\\','/')" 2>&1 | Out-String
    if ($LASTEXITCODE -ne 0) { $fsBad += "schema ${fsSf}: $($fsOut.Trim())"; $fsFail = $true }
}
# reference seed (units + VAT/GST, both databases) must load and leave rows
$fsSeedSql = Join-Path $stage "runtime\seed_reference.sql"
$fsOut = & (Join-Path $mysqlDir "bin\mysql.exe") "-uroot" "-h127.0.0.1" "-P$fsMyPort" -e "source $($fsSeedSql -replace '\\','/')" 2>&1 | Out-String
if ($LASTEXITCODE -ne 0) { $fsBad += "seed load: $($fsOut.Trim())"; $fsFail = $true }
$fsRef = ((& (Join-Path $mysqlDir "bin\mysql.exe") "-uroot" "-h127.0.0.1" "-P$fsMyPort" -N -e "SELECT IF((SELECT COUNT(*) FROM cardio.units) >= 10 AND (SELECT COUNT(*) FROM cardio.vat) >= 8, 'OK', 'BAD')" 2>&1 | Out-String)).Trim()
if ($fsRef -ne 'OK') { $fsBad += "seed rows missing (units>=10 vat>=8): got '$fsRef'"; $fsFail = $true }
# original-data seed (customers, stock, dc, invoices) must load and leave rows
$fsOrigSql = Join-Path $stage "runtime\seed_original.sql"
$fsOut = & (Join-Path $mysqlDir "bin\mysql.exe") "-uroot" "-h127.0.0.1" "-P$fsMyPort" -e "source $($fsOrigSql -replace '\\','/')" 2>&1 | Out-String
if ($LASTEXITCODE -ne 0) { $fsBad += "original seed load: $($fsOut.Trim())"; $fsFail = $true }
$fsRef2 = ((& (Join-Path $mysqlDir "bin\mysql.exe") "-uroot" "-h127.0.0.1" "-P$fsMyPort" -N -e "SELECT IF((SELECT COUNT(*) FROM cardio.customers) >= 1 AND (SELECT COUNT(*) FROM cardio.stock) >= 1 AND (SELECT COUNT(*) FROM cardio.tax_invoice) >= 1, 'OK', 'BAD')" 2>&1 | Out-String)).Trim()
if ($fsRef2 -ne 'OK') { $fsBad += "original rows missing (customers/stock/tax_invoice): got '$fsRef2'"; $fsFail = $true }
# letterhead must carry the real e-mail (Cloudflare obfuscation must never come back)
$fsLh = Get-Content -Raw (Join-Path $stage "templates\tax_invoice_view.htm")
if ($fsLh -notmatch 'hyd\.mahalakshmi@gmail\.com' -or $fsLh -match 'data-cfemail') { $fsBad += "letterhead e-mail missing or obfuscated in tax_invoice_view.htm"; $fsFail = $true }
$fsJs = Get-Content -Raw -Encoding UTF8 (Join-Path $stage "include\runnerJS\RunnerAll.js")
if ($fsJs -match "PAGE_PRINT\),target:'_blank'") { $fsBad += "RunnerAll.js -> print still targets _blank (Chrome blocks it silently)"; $fsFail = $true }
if ($fsJs -notmatch "Print failed") { $fsBad += "RunnerAll.js -> print error alert missing"; $fsFail = $true }
$fsVa = Get-Content -Raw -Encoding UTF8 (Join-Path $stage "templates\tax_invoice_view.htm")
if ($fsVa -notmatch 'view-actions\{display:none' -or $fsVa -notmatch 'class="view-actions"') { $fsBad += "tax_invoice_view.htm -> print-only action hide missing"; $fsFail = $true }
$fsVa = Get-Content -Raw -Encoding UTF8 (Join-Path $stage "templates\dc_view.htm")
if ($fsVa -notmatch 'view-actions\{display:none' -or $fsVa -notmatch 'class="view-actions"') { $fsBad += "dc_view.htm -> print-only action hide missing"; $fsFail = $true }
$fsVa = Get-Content -Raw -Encoding UTF8 (Join-Path $stage "templates\purchase_invoice_view.htm")
if ($fsVa -notmatch 'view-actions\{display:none' -or $fsVa -notmatch 'class="view-actions"') { $fsBad += "purchase_invoice_view.htm -> print-only action hide missing"; $fsFail = $true }
$ErrorActionPreference = "Stop"
New-Item -ItemType Directory -Force -Path (Join-Path $stage "logs"), (Join-Path $stage "data\sessions") | Out-Null
$fsSha = if ($env:GITHUB_SHA) { $env:GITHUB_SHA.Substring(0, [Math]::Min(7, $env:GITHUB_SHA.Length)) } else { "local" }
Set-Content -Path (Join-Path $stage "data\build_info.txt") -Value ($fsSha + " built " + (Get-Date -Format "yyyy-MM-dd HH:mm")) -Encoding ascii
$env:POS_DB_PORT = "$fsMyPort"
$fsPhp = Start-Process -FilePath (Join-Path $stage "runtime\php\php.exe") -ArgumentList @(
    "-S", "127.0.0.1:$fsPhpPort", "-t", $stage,
    "-d", "auto_prepend_file=$(Join-Path $stage 'runtime\php85_compat.php')",
    "-d", "display_errors=1",
    "-d", "output_buffering=4096",
    "-d", "log_errors=1",
    "-d", "error_log=$(Join-Path $stage 'logs\php-error.log')",
    "-d", "session.save_path=$(Join-Path $stage 'data\sessions')",
    (Join-Path $stage "runtime\router.php")
) -PassThru -WindowStyle Hidden -RedirectStandardOutput (Join-Path $build "fs-php.out") -RedirectStandardError (Join-Path $build "fs-php.err")
Remove-Item Env:\POS_DB_PORT -ErrorAction SilentlyContinue
$fsUp2 = $false
for ($i = 0; $i -lt 40; $i++) {
    try { $wr = Invoke-WebRequest -Uri "http://127.0.0.1:$fsPhpPort/menu.php" -UseBasicParsing -TimeoutSec 5; $fsUp2 = $true; break } catch { Start-Sleep -Milliseconds 500 }
}
if (-not $fsUp2) {
    $fsWhy = ""
    if (Test-Path (Join-Path $build "fs-php.err")) { $fsWhy = ((Get-Content (Join-Path $build "fs-php.err") -Tail 6) -join " | ") }
    if (Test-Path (Join-Path $build "fs-php.out")) { $fsWhy += " || out: " + ((Get-Content (Join-Path $build "fs-php.out") -Tail 6) -join " | ") }
    $fsBad += "php -S never answered on port $fsPhpPort :: $fsWhy"; $fsFail = $true
} else {
    foreach ($fsPage in @("menu.php", "customers_list.php", "stock_list.php", "dc_list.php", "tax_invoice_list.php", "purchase_invoice_list.php", "stock_print.php?all=1")) {
        try {
            $wr = Invoke-WebRequest -Uri "http://127.0.0.1:$fsPhpPort/$fsPage" -UseBasicParsing -TimeoutSec 25
            $fsBody = [string]$wr.Content
            if ($wr.StatusCode -ne 200) { $fsBad += "$fsPage -> HTTP $($wr.StatusCode)"; $fsFail = $true }
            elseif ($fsBody -match "Fatal error|Maximum call stack|Parse error|Uncaught ") {
                $fsM = [regex]::Match($fsBody, "(Fatal error|Maximum call stack|Parse error|Uncaught ).{0,220}")
                $fsBad += "$fsPage -> $(($fsM.Value -replace '\s+',' '))"; $fsFail = $true
            }
            elseif ($fsBody.Length -lt 500) { $fsBad += "$fsPage -> body only $($fsBody.Length) B"; $fsFail = $true }
            elseif ($fsPage -like "*_list.php" -and $fsBody -notmatch 'class="breadcrumb"') { $fsBad += "$fsPage -> breadcrumb trail missing"; $fsFail = $true }
            elseif ($fsPage -like "*_print.php*" -and $fsBody -notmatch 'window.print()') { $fsBad += "$fsPage -> Print button missing"; $fsFail = $true }
            elseif ($fsPage -like "*_print.php*" -and ($fsBody -notmatch "addEventListener" -or $fsBody -notmatch 'onclick="window\.print\(\)"' )) { $fsBad += "$fsPage -> auto-print or fallback print button missing"; $fsFail = $true }
            elseif ($fsPage -eq "menu.php" -and ($fsBody -notmatch 'navbar-brand' -or $fsBody -notmatch 'Build ')) { $fsBad += "$fsPage -> brand header or build stamp missing"; $fsFail = $true }
        } catch { $fsBad += "$fsPage -> $($_.Exception.Message)"; $fsFail = $true }
    }
    # second pass WITH a session cookie: exercises session write/read + shutdown
    try {
        $fsSess = New-Object Microsoft.PowerShell.Commands.WebRequestSession
        $null = Invoke-WebRequest -Uri "http://127.0.0.1:$fsPhpPort/menu.php" -UseBasicParsing -TimeoutSec 25 -WebSession $fsSess
        $wr2 = Invoke-WebRequest -Uri "http://127.0.0.1:$fsPhpPort/menu.php" -UseBasicParsing -TimeoutSec 25 -WebSession $fsSess
        if ([string]$wr2.Content -match "Fatal error|Maximum call stack") { $fsBad += "session pass -> fatal in body"; $fsFail = $true }
    } catch { $fsBad += "session pass -> $($_.Exception.Message)"; $fsFail = $true }
    # include-chain ladder: cumulative requires (DOCUMENT_ROOT-based paths),
    # environment dump probe, real bootstrap and menu's pre-RunnerPage part.
    # Every probe body is captured so the annotation shows the ACTUAL error.
    $fsProbeDir = $stage
    New-Item -ItemType Directory -Force -Path $fsProbeDir | Out-Null
    $fsChain = @(
        @("p01_phpfunctions", "include/phpfunctions.php"),
        @("p02_locale", "include/locale.php"),
        @("p03_events", "include/events.php"),
        @("p04_common", "include/commonfunctions.php"),
        @("p05_dal", "include/dal.php"),
        @("p06_appsettings", "include/appsettings.php"),
        @("p07_json", "classes/json.php")
    )
    $fsSrc0 = '<?php echo "PROBE_OK p00 cwd=" . getcwd() . " docroot=" . ($_SERVER["DOCUMENT_ROOT"] ?? "-") . " ip=" . ini_get("include_path") . " stackmax=" . ini_get("zend.max_allowed_stack_size") . " php=" . PHP_VERSION;'
    Set-Content -Path (Join-Path $fsProbeDir "smoke_p00_diag.php") -Value $fsSrc0 -Encoding ASCII
    $fsIncList = @()
    foreach ($fsC in $fsChain) {
        $fsIncList += $fsC[1]
        $fsReq = ($fsIncList | ForEach-Object { 'require_once $_SERVER["DOCUMENT_ROOT"] . "/' + $_ + '";' }) -join "`r`n"
        $fsSrc = '<?php' + "`r`n" + $fsReq + "`r`n" + 'echo "PROBE_OK $($fsC[0])";'
        Set-Content -Path (Join-Path $fsProbeDir "smoke_$($fsC[0]).php") -Value $fsSrc -Encoding ASCII
    }
    $fsSrc8 = '<?php' + "`r`n" + 'require_once $_SERVER["DOCUMENT_ROOT"] . "/include/dbcommon.php";' + "`r`n" + 'echo "PROBE_OK p08_dbcommon";'
    Set-Content -Path (Join-Path $fsProbeDir "smoke_p08_dbcommon.php") -Value $fsSrc8 -Encoding ASCII
    $fsSrc9 = '<?php' + "`r`n" + 'require_once $_SERVER["DOCUMENT_ROOT"] . "/include/dbcommon.php";' + "`r`n" + 'require_once $_SERVER["DOCUMENT_ROOT"] . "/include/xtempl.php";' + "`r`n" + 'require_once $_SERVER["DOCUMENT_ROOT"] . "/classes/cipherer.php";' + "`r`n" + 'require_once $_SERVER["DOCUMENT_ROOT"] . "/include/tax_invoice_events.php";' + "`r`n" + '$layout = new TLayout("menu_bootstrap1", "OfficeOffice", "MobileOffice");' + "`r`n" + '$layout->version = 3;' + "`r`n" + 'echo "PROBE_OK p09_menuparts";'
    Set-Content -Path (Join-Path $fsProbeDir "smoke_p09_menuparts.php") -Value $fsSrc9 -Encoding ASCII
    # line-based bisect of customers_list.php: cut BEFORE each stage statement
    $fsClPath = Join-Path $stage "customers_list.php"
    $fsCl = @(Get-Content $fsClPath)
    $fsCutMarks = @(
        @("p10_prext", '$xt = new Xtempl'),
        @("p11_precreate", 'createListPage'),
        @("p12_preprep", 'prepareForBuildPage'),
        @("p13_preshow", '$pageObject->showPage')
    )
    foreach ($fsK in $fsCutMarks) {
        $fsLn = -1
        for ($fsI = 0; $fsI -lt $fsCl.Count; $fsI++) {
            if ($fsCl[$fsI].Contains($fsK[1])) { $fsLn = $fsI; break }
        }
        if ($fsLn -lt 1) { $fsBad += "PROBE gen: marker '$($fsK[1])' not found in customers_list.php"; $fsFail = $true; continue }
        $fsPart = ($fsCl[0..($fsLn - 1)]) -join "`r`n"
        $fsSrcN = $fsPart + "`r`n" + 'echo "PROBE_OK $($fsK[0])";'
        Set-Content -Path (Join-Path $fsProbeDir "smoke_$($fsK[0]).php") -Value $fsSrcN -Encoding ASCII
    }
    $fsProbeNames = @("p00_diag", "p01_phpfunctions", "p02_locale", "p03_events", "p04_common", "p05_dal", "p06_appsettings", "p07_json", "p08_dbcommon", "p09_menuparts", "p10_prext", "p11_precreate", "p12_preprep", "p13_preshow")
    $fsPass = @()
    foreach ($fsP in $fsProbeNames) {
        try {
            $wr = Invoke-WebRequest -Uri "http://127.0.0.1:$fsPhpPort/smoke_$fsP.php" -UseBasicParsing -TimeoutSec 25
            $pb = ([string]$wr.Content) -replace '\s+', ' '
            if ($pb -match 'PROBE_OK') {
                $fsPass += $fsP
                if ($fsP -eq 'p00_diag') {
                    Write-Host "    $pb"
                    if ($pb -notmatch 'php=8\.5\.') { $fsBad += "SHIPPED PHP IS NOT 8.5.x :: $pb"; $fsFail = $true }
                }
            }
            elseif ($pb -match 'Maximum call stack') { $fsBad += "PROBE $fsP STACK: " + $pb.Substring(0, [Math]::Min(320, $pb.Length)); $fsFail = $true }
            else { $fsBad += "PROBE $fsP BODY: " + $pb.Substring(0, [Math]::Min(320, $pb.Length)); $fsFail = $true }
        } catch { $fsBad += "PROBE $fsP EX: $($_.Exception.Message)"; $fsFail = $true }
    }
    if ($fsPass.Count -gt 0) { Write-Host "    probes passed: $($fsPass -join ', ')" }
    # breadcrumbs: fatal-context.log (file:line + session map) + php-error.log tail
    if ($fsFail) {
        $fsFcLog = Join-Path $stage "logs\fatal-context.log"
        if (Test-Path $fsFcLog) { $fsBad += "fatal-context: " + ((Get-Content $fsFcLog -Tail 2) -join " || ") }
        $fsPeLog = Join-Path $stage "logs\php-error.log"
        if (Test-Path $fsPeLog) { $fsBad += "php-error tail: " + ((Get-Content $fsPeLog -Tail 8) -join " | ") }
    }
}
Get-ChildItem (Join-Path $stage "smoke_*.php") -ErrorAction SilentlyContinue | Remove-Item -Force -ErrorAction SilentlyContinue
try { Stop-Process -Id $fsPhp.Id -Force -ErrorAction SilentlyContinue } catch { }
try { Stop-Process -Id $fsServer.Id -Force -ErrorAction SilentlyContinue } catch { }
Start-Sleep -Seconds 2
if (Test-Path $fsData) { Remove-Item $fsData -Recurse -Force -ErrorAction SilentlyContinue }
if ($fsFail) {
    Write-Host "::error::FULL-STACK WEB SMOKE FAILED: $($fsBad -join ' ;; ')"
    throw "full-stack web smoke failed - see FULL-STACK WEB SMOKE annotation"
}
Write-Host "    full-stack web smoke OK: 6 pages + session pass, no fatals (staged app on shipped MySQL/PHP)"

# fresh data/log dirs are created on first run; leave empty placeholders out
foreach ($d in @("data", "logs")) {
    $p = Join-Path $stage $d
    if (-not (Test-Path $p)) { New-Item -ItemType Directory -Path $p | Out-Null }
    Set-Content -Path (Join-Path $p ".keep") -Value "" -Encoding ASCII
}

# ------------------------------------------------------------- portable ------
Say "Portable zip"
$portableZip = Join-Path $dist "MahalakshmiPOS-Portable-Win64-$Version.zip"
if (Test-Path $portableZip) { Remove-Item $portableZip -Force }
Compress-Archive -Path (Join-Path $stage "*") -DestinationPath $portableZip
Write-Host "    $portableZip"

# ----------------------------------------------------------- installer -------
if ($PortableOnly) {
    Say "Done (portable only). Output: $dist"
    exit 0
}

Say "Looking for Inno Setup (ISCC.exe)"
$iscc = $null
foreach ($c in @(
    (Join-Path ${env:ProgramFiles(x86)} "Inno Setup 6\ISCC.exe"),
    (Join-Path $env:ProgramFiles "Inno Setup 6\ISCC.exe"),
    (Join-Path ${env:ProgramFiles(x86)} "Inno Setup 5\ISCC.exe")
)) {
    if ($c -and (Test-Path $c)) { $iscc = $c; break }
}
if (-not $iscc) {
    $reg = Get-ItemProperty "HKLM:\SOFTWARE\Microsoft\Windows\CurrentVersion\Uninstall\*" -ErrorAction SilentlyContinue |
           Where-Object { $_.DisplayName -like "*Inno Setup*" } |
           ForEach-Object { Join-Path $_.InstallLocation "ISCC.exe" } |
           Where-Object { Test-Path $_ } | Select-Object -First 1
    if ($reg) { $iscc = $reg }
}
if (-not $iscc) {
    Warn "Inno Setup not found."
    if ($env:CI -or $env:GITHUB_ACTIONS) {
        Write-Host "    CI environment: installing Inno Setup 6 silently ..." -ForegroundColor Cyan
        $answer = "y"
    } else {
        $answer = Read-Host "Download + install Inno Setup 6 automatically? [y/N]"
    }
    if ($answer -eq "y" -or $answer -eq "Y") {
        $isSetup = Join-Path $cache "innosetup.exe"
        Fetch "https://jrsoftware.org/download.php/is.exe" $isSetup
        Start-Process -FilePath $isSetup -ArgumentList "/VERYSILENT", "/SUPPRESSMSGBOXES", "/NORESTART", "/SP-" -Wait
        foreach ($c in @(
            (Join-Path ${env:ProgramFiles(x86)} "Inno Setup 6\ISCC.exe"),
            (Join-Path $env:ProgramFiles "Inno Setup 6\ISCC.exe")
        )) { if ($c -and (Test-Path $c)) { $iscc = $c; break } }
    }
}
if ($iscc) {
    Say "Compiling installer"
    & $iscc "/DMyAppVersion=$Version" (Join-Path $pkg "installer\MahalakshmiPOS.iss")
    if ($LASTEXITCODE -ne 0) { throw "ISCC failed with code $LASTEXITCODE" }
    Say "Done. Installer + portable zip are in: $dist"
} else {
    Warn "Installer skipped (Inno Setup missing). Portable zip is in: $dist"
    Warn "Install Inno Setup 6 (https://jrsoftware.org/) and re-run this script to get Setup.exe."
}
