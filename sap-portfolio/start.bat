@echo off
title SAP Portfolio - Start
cd /d "%~dp0"

echo.
echo   ============================================
echo     Yuda Hernawan - SAP Portfolio
echo     Starting Docker container...
echo   ============================================
echo.

REM Check Docker is running
docker info >nul 2>&1
if errorlevel 1 (
    echo   [ERROR] Docker is not running.
    echo   Please start Docker Desktop first, then run this script again.
    echo.
    pause
    exit /b 1
)

echo   [1/3] Building image (first run only, may take a few minutes)...
docker compose build

echo   [2/3] Starting container...
docker compose up -d

echo   [3/3] Waiting for the web server to respond...
set /a tries=0
:waitloop
set /a tries+=1
curl -s -o nul http://localhost:8080/ 2>nul
if not errorlevel 1 goto ready
if %tries% geq 30 (
    echo   [WARN] Server did not respond in time. Check logs with: docker compose logs
    goto done
)
timeout /t 2 /nobreak >nul
goto waitloop

:ready
echo.
echo   ============================================
echo     ✅ Up and running!
echo        http://localhost:8080
echo   ============================================
echo.
start "" http://localhost:8080

:done
echo.
pause
