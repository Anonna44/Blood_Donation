@echo off
cd /d "%~dp0."
title SMD - %~1
"_runtime\php83\php.exe" "_runtime\serve-role.php" "%~1" "%~2"
echo.
pause
