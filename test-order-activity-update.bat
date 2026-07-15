@echo off
echo ========================================
echo Testing Order Activity Update Fix
echo ========================================
echo.

cd /d "d:\xammp 8.0.2\htdocs\belzzo"

echo [1/3] Running UpdateShipmentStatus command...
echo.
php artisan shipment:update-status
echo.

echo [2/3] Checking Laravel logs for updates...
echo.
powershell "Get-Content storage/logs/laravel.log -Tail 20 | Select-String 'Order activity updated'"
echo.

echo [3/3] Test complete!
echo.
echo Next steps:
echo 1. Check database to verify order_activity is updated
echo 2. Run: type storage\logs\laravel.log
echo 3. Check one_delevery_res column has valid JSON
echo.
pause
