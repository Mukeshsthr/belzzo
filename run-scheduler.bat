@echo off
cd /d "d:\xammp 8.0.2\htdocs\belzzo"
php artisan schedule:run >> storage/logs/scheduler.log 2>&1
