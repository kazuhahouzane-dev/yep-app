@echo off
echo Starting Yep.org Auto-Cleanup Scheduler...
echo This will delete posts older than 1 hour every 5 minutes.
echo Press Ctrl+C to stop.
echo.

:loop
echo [%date% %time%] Running cleanup...
php artisan posts:cleanup
echo.
echo Waiting 5 minutes before next cleanup...
timeout /t 300 /nobreak >nul
goto loop
