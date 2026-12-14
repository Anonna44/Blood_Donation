@echo off
setlocal EnableExtensions
title Smart Blood Donor - Server
cd /d "%~dp0"
echo ================================================
echo   Smart Blood Donor ^& Emergency Management
echo ================================================
echo.
set "PHP=%~dp0_runtime\php83\php.exe"
set "TMPD=%TEMP%\smd_start"
if not exist "%TMPD%" mkdir "%TMPD%" >nul 2>&1

if not exist "%PHP%" (
  echo [ERROR] _runtime\php83\php.exe paoa jayni.
  echo Puro SMD folder extract kora ache kina dekho.
  echo.
  pause
  exit /b 1
)

rem --- Windows jodi download kore block kore thake, unblock kori ---
powershell -NoProfile -ExecutionPolicy Bypass -Command "Get-ChildItem -LiteralPath '%~dp0_runtime\php83' -File -ErrorAction SilentlyContinue | Unblock-File -ErrorAction SilentlyContinue; foreach($f in @('%~dp0.env','%~dp0.database.sqlite','%~dp0artisan')){ if(Test-Path -LiteralPath $f){ Unblock-File -LiteralPath $f -ErrorAction SilentlyContinue } }" > "%TMPD%\unblock.txt" 2>&1

rem --- bundled PHP ei PC-te chole kina ---
"%PHP%" -r "echo 'PHPOK';" > "%TMPD%\php.txt" 2>&1
findstr /c:"PHPOK" "%TMPD%\php.txt" > "%TMPD%\php2.txt" 2>&1
if errorlevel 1 (
  echo [ERROR] Ei PC-te bundled PHP chalu hocche na.
  echo.
  type "%TMPD%\php.txt"
  echo.
  echo Somadhan: Microsoft Visual C++ 2015-2022 Redistributable x64 install koro
  echo   https://aka.ms/vs/17/release/vc_redist.x64.exe
  echo Tarpor abar start.bat chalao.
  echo.
  pause
  exit /b 1
)

rem --- free port khuji: netstat na, asole bind kore dekhe ---
set "PORT=0"
"%PHP%" "%~dp0_runtime\freeport.php" 8000 8060 1 > "%TMPD%\port.txt" 2>&1
set /p PORT=<"%TMPD%\port.txt"
if not defined PORT set "PORT=0"
if "%PORT%"=="0" goto noport

echo Server:  http://127.0.0.1:%PORT%
echo Admin :  admin@blood.test / password123
echo.
echo Ei window bondho korle server bondho hobe.
echo ================================================
echo.

rem --- server uthe answer dile tarpor browser kholo (default browser na thakleo cholbe) ---
start "SMD browser" /min "%PHP%" "%~dp0_runtime\open-url.php" %PORT%

"%PHP%" artisan serve --host=127.0.0.1 --port=%PORT%
echo.
echo Server bondho hoye geche.
echo.
echo Jodi upore "Failed to listen" lekha thake:
echo   - Windows Firewall ba antivirus php.exe ke block korche
echo   - othoba oi port onno program dhore rekheche
echo   Abar start.bat chalao, nijei onno free port nibe.
echo   Bistarito jante diagnose.bat chalao.
echo.
pause
exit /b 0

:noport
echo [ERROR] 8000-8060 er moddhe kono free port paoa jayni.
echo.
echo Ei port gulo ekhon ke dhore ache:
netstat -ano | findstr ":8000 :8001 :8002 :8003 :8004 :8005" | findstr LISTENING
echo.
echo Windows reserved range dekhte admin CMD-te chalao:
echo   netsh interface ipv4 show excludedportrange protocol=tcp
echo.
echo Age theke khola SMD server window bondho koro, PC restart diye
echo abar start.bat chalao. Na hole diagnose.bat chaliye amake dekhao.
echo.
pause
exit /b 1
