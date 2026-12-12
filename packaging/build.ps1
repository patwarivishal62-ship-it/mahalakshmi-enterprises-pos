<#
 Stub wrapper for packaging\build.ps1 (called by CI and BUILD-WINDOWS.bat).
 Parses the real script FIRST so syntax errors surface as line-numbered
 GitHub Actions annotations instead of a silent exit code 1.
#>
param(
    [string]$Version = "1.0.0",
    [switch]$PortableOnly,
    [switch]$SkipDownloads,
    [string]$PhpUrl = "",
    [string]$MysqlUrl = ""
)
$ErrorActionPreference = "Stop"
$main = Join-Path $PSScriptRoot "build-main.ps1"
$tokens = $null
$errors = $null
[void][System.Management.Automation.Language.Parser]::ParseFile($main, [ref]$tokens, [ref]$errors)
if ($errors -and $errors.Count -gt 0) {
    foreach ($e in $errors) {
        $msg = $e.Message -replace "\s+", " "
        Write-Host "::error::PARSE ERROR build-main.ps1 line $($e.Extent.StartLineNumber): $msg"
    }
    exit 1
}
& $main -Version $Version -PortableOnly:$PortableOnly -SkipDownloads:$SkipDownloads -PhpUrl $PhpUrl -MysqlUrl $MysqlUrl
exit $LASTEXITCODE
