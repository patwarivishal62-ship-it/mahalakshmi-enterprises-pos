@echo off
setlocal
set "ROOT=%~dp0.."
if not exist "%ROOT%\runtime\php\php.exe" (
  echo PHP runtime missing - nothing to stop.
  pause
  exit /b 1
)
"%ROOT%\runtime\php\php.exe" "%~dp0launcher.php" stop %*
set "RC=%errorlevel%"
if not "%RC%"=="0" pause
exit /b %RC%
