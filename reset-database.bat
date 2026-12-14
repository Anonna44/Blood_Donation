@echo off
title Smart Blood Donor - Reset Demo Database
cd /d "%~dp0"
echo ================================================
echo   Database reset (demo data again)
echo ================================================
echo.
echo Ei step-e sob purono data muchhe giye notun demo data bosbe.
pause
if exist ".database.sqlite" del /f /q ".database.sqlite"
type nul > ".database.sqlite"
"_runtime\php83\php.exe" artisan migrate:fresh --seed --force
echo.
echo Done. Ekhon start.bat chalan.
pause
