@echo off
echo Starting Laravel Queue Worker...
echo This window must remain open for emails to be sent.
echo Press Ctrl+C to stop.
echo.
cd /d "d:\xammp 8.0.2\htdocs\belzzo"
php artisan queue:work --sleep=3 --tries=3 --timeout=60
pause
