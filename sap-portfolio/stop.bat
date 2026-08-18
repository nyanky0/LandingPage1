@echo off
title SAP Portfolio - Stop
cd /d "%~dp0"

echo.
echo   ============================================
echo     Yuda Hernawan - SAP Portfolio
echo     Stopping Docker container...
echo   ============================================
echo.

docker info >nul 2>&1
if errorlevel 1 (
    echo   [ERROR] Docker is not running.
    echo.
    pause
    exit /b 1
)

docker compose down

echo.
echo   ✅ Container stopped and removed.
echo   Data in the app storage volume is preserved
echo   (run start.bat anytime to launch again).
echo.
pause
