@echo off
echo Starting automatic post cleanup scheduler...
echo This will run every 5 minutes and delete posts older than 1 hour.
echo Press Ctrl+C to stop the scheduler.
echo.

php run_scheduler.php

pause
