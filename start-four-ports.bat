@echo off
setlocal EnableExtensions
title Smart Blood Donor - 4 roles at once
cd /d "%~dp0."
set "PHP=%~dp0_runtime\php83\php.exe"
set "PORTDIR=%TEMP%\smd_ports"
echo ================================================
echo   SMART BLOOD DONOR - FOUR ROLES LIVE
echo ================================================
echo.
if not exist "%PHP%" (
  echo [ERROR] _runtime\php83\php.exe paoa jayni. Puro SMD folder extract koro.
  pause
  exit /b 1
)

rem --- purono port file muchi ---
if exist "%PORTDIR%" rmdir /s /q "%PORTDIR%" >nul 2>&1
mkdir "%PORTDIR%" >nul 2>&1

echo   4 ta server window khulche (Donor, Admin, Recipient, Hospital)...
echo   Prottek ta nijer moto kaj kora port khuje nibe.
echo.

start "SMD - Donor" "%~dp0serve-one.bat" Donor 8000
start "SMD - Admin" "%~dp0serve-one.bat" Admin 8010
start "SMD - Recipient" "%~dp0serve-one.bat" Recipient 8020
start "SMD - Hospital" "%~dp0serve-one.bat" Hospital 8030

rem --- server gulo sotti utheche kina dekhe tab khole ---
"%PHP%" "%~dp0_runtime\open-tabs.php"

echo.
echo Jodi kono tab na khole, upore ROLE ar URL dekhe nijei khulo.
echo NOTE: 4 ta SMD window bondho korle server bondho hobe.
echo Ei window ta ekhon bondho korte paro.
echo.
pause
exit /b 0
