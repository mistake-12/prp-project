@echo off
echo Starting GatewayWorker services for Windows...
echo.

echo Starting Register service...
start "Register" cmd /k "php start_register_win.php"

timeout /t 2 /nobreak >nul

echo Starting Gateway service...
start "Gateway" cmd /k "php start_gateway_win.php"

timeout /t 2 /nobreak >nul

echo Starting BusinessWorker service...
start "BusinessWorker" cmd /k "php start_businessworker_win.php"

echo.
echo All services started! Please keep all windows open.
echo Press any key to exit this window (services will continue running)...
pause >nul

