@echo off
setlocal
set "ROOT=%~dp0.."
if not exist "%ROOT%\runtime\php\php.exe" (
  echo.
  echo  PHP runtime not found at:
  echo    %ROOT%\runtime\php\php.exe
  echo  The installation seems incomplete. Please run the installer again.
  echo.
  pause
  exit /b 1
)
"%ROOT%\runtime\php\php.exe" "%~dp0launcher.php" start %*
set "RC=%errorlevel%"
if not "%RC%"=="0" (
  echo.
  echo  Startup failed - see logs\launcher.log in the installation folder.
  pause
)
exit /b %RC%
