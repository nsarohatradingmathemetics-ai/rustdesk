@echo off
setlocal
powershell.exe -NoProfile -File "%~dp0installer\build-local.ps1"
set "BUILD_RESULT=%ERRORLEVEL%"
if not "%BUILD_RESULT%"=="0" pause
exit /b %BUILD_RESULT%
