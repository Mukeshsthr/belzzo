@echo off
REM OneDelivery Fetch - Easy Runner for Windows
REM Double-click this file to run the command

echo ========================================
echo   OneDelivery Fetch - Easy Runner
echo ========================================
echo.

REM Change to project directory
cd /d "d:\xammp 8.0.2\htdocs\belzzo"

echo Current directory: %CD%
echo.

REM Show menu
echo What would you like to do?
echo.
echo 1. Fetch 5 orders (Test)
echo 2. Fetch 10 orders
echo 3. Fetch 50 orders (Default)
echo 4. Fetch 100 orders
echo 5. Force update 10 orders
echo 6. Check how many orders need data
echo 7. View recent logs
echo 8. Exit
echo.

set /p choice="Enter your choice (1-8): "

if "%choice%"=="1" goto fetch5
if "%choice%"=="2" goto fetch10
if "%choice%"=="3" goto fetch50
if "%choice%"=="4" goto fetch100
if "%choice%"=="5" goto force10
if "%choice%"=="6" goto check
if "%choice%"=="7" goto logs
if "%choice%"=="8" goto end

echo Invalid choice!
pause
goto end

:fetch5
echo.
echo Running: php artisan one_delivery:fetch --limit=5
echo.
php artisan one_delivery:fetch --limit=5
goto done

:fetch10
echo.
echo Running: php artisan one_delivery:fetch --limit=10
echo.
php artisan one_delivery:fetch --limit=10
goto done

:fetch50
echo.
echo Running: php artisan one_delivery:fetch --limit=50
echo.
php artisan one_delivery:fetch --limit=50
goto done

:fetch100
echo.
echo Running: php artisan one_delivery:fetch --limit=100
echo.
php artisan one_delivery:fetch --limit=100
goto done

:force10
echo.
echo Running: php artisan one_delivery:fetch --limit=10 --force
echo.
php artisan one_delivery:fetch --limit=10 --force
goto done

:check
echo.
echo Checking orders...
echo.
php artisan tinker --execute="$withAwb = \App\Models\tbl_order::whereNotNull('awb_no')->where('awb_no', '<>', '')->count(); $withTracking = \App\Models\tbl_order::whereNotNull('one_delevery_res')->where('one_delevery_res', '<>', '')->count(); echo \"Orders with AWB: $withAwb\n\"; echo \"Orders with tracking: $withTracking\n\"; echo \"Orders needing fetch: \" . ($withAwb - $withTracking) . \"\\n\";"
goto done

:logs
echo.
echo Recent logs (last 30 lines):
echo.
powershell -Command "Get-Content storage\logs\laravel.log -Tail 30"
goto done

:done
echo.
echo ========================================
echo   Operation completed!
echo ========================================
echo.
pause

:end
