@echo off
title Mahalakshmi POS - build installer
echo ============================================================
echo   Mahalakshmi POS - builds the Windows installer (Setup.exe)
echo   Needs: Windows + internet. Takes a few minutes.
echo ============================================================
echo.
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0packaging\build.ps1" %*
set "RC=%errorlevel%"
echo.
if "%RC%"=="0" (
  echo  DONE. Your installer is in:  packaging\build\dist\
  echo  (also printed above - copy the .exe to any PC to install)
) else (
  echo  Build failed (code %RC%).
)
echo.
pause
exit /b %RC%
