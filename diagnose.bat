@echo off
setlocal EnableExtensions
title Smart Blood Donor - Diagnose
cd /d "%~dp0"
echo ================================================
echo   SMART BLOOD DONOR - DIAGNOSE
echo   Server na uthle ei window er sob lekha amake dao
echo ================================================
echo.
set "PHP=%~dp0_runtime\php83\php.exe"
if not exist "%PHP%" (
  echo [X] _runtime\php83\php.exe nei.
  echo     Puro SMD folder extract koro, zip er vitore theke chalio na.
  echo.
  pause
  exit /b 1
)

echo [1] PHP chole kina:
"%PHP%" -v
echo.

echo [2] Project file ache kina:
if exist "%~dp0artisan" (echo    OK  artisan) else (echo    NEI artisan)
if exist "%~dp0vendor\autoload.php" (echo    OK  vendor) else (echo    NEI vendor - puro folder extract koro)
if exist "%~dp0.env" (echo    OK  .env) else (echo    NEI .env)
if exist "%~dp0.database.sqlite" (echo    OK  .database.sqlite) else (echo    NEI .database.sqlite)
echo.

echo [3] 8000-8010 er moddhe prothom free port:
"%PHP%" "%~dp0_runtime\freeport.php" 8000 8010 1
echo.

echo [4] Ei port gulo ke dhore ache:
netstat -ano | findstr ":8000 :8001 :8002 :8003 :8004" | findstr LISTENING
echo.

echo [5] Windows reserved port range:
netsh interface ipv4 show excludedportrange protocol=tcp
echo.

echo [6] Server asole uthe kina - 12 second test:
set "TESTPORT=0"
"%PHP%" "%~dp0_runtime\freeport.php" 8000 8010 1 > "%TEMP%\smd_diag_port.txt" 2>&1
set /p TESTPORT=<"%TEMP%\smd_diag_port.txt"
if "%TESTPORT%"=="0" (
  echo    Kono free port nei, tai test kora gelo na.
) else (
  start "SMD diag server" "%PHP%" -S 127.0.0.1:%TESTPORT% -t public
  powershell -NoProfile -Command "for($i=0;$i -lt 20;$i++){ try{ $r=Invoke-WebRequest -UseBasicParsing -Uri 'http://127.0.0.1:%TESTPORT%/login' -TimeoutSec 2; Write-Host ('    OK  server utheche, HTTP ' + $r.StatusCode + ' port %TESTPORT%'); break }catch{ Start-Sleep -Milliseconds 500 } }"
  powershell -NoProfile -Command "Get-Process php -ErrorAction SilentlyContinue | Where-Object { $_.Path -like '*_runtime*' } | Stop-Process -Force -ErrorAction SilentlyContinue"
)
echo.
echo [7] Jodi [1]-[4] sob OK kintu browser e page khole na:
echo     - Windows Defender Firewall e php.exe allow koro
echo     - antivirus er web shield bondho koro
echo     - othoba PC restart diye abar start.bat chalao
echo.
pause
