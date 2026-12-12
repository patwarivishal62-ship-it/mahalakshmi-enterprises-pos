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
if not exist "%SystemRoot%\System32\vcruntime140.dll" if not exist "%ROOT%\runtime\php\vcruntime140.dll" goto :missingdll
if not exist "%SystemRoot%\System32\vcruntime120.dll" if not exist "%ROOT%\runtime\mysql\bin\vcruntime120.dll" goto :missingdll
"%ROOT%\runtime\php\php.exe" "%~dp0launcher.php" start %*
set "RC=%errorlevel%"
if not "%RC%"=="0" (
  echo.
  echo  Startup failed - see logs\launcher.log in the installation folder.
  pause
)
exit /b %RC%

:missingdll
echo.
echo  [ERROR] This PC is missing a Windows component (Visual C++ runtime).
echo  Install both files from the "runtime\redist" folder of this installation:
echo     vc_redist.x64.exe
echo     vcredist_x64_2013.exe
echo  Then run start.bat again.
echo.
pause
exit /b 1
