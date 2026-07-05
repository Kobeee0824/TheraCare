@echo off
echo ========================================
echo    TheraCare Community Blog Unit Tests
echo ========================================
echo.
echo Running comprehensive unit test suite...
echo.

cd /d "C:\xampp\htdocs\TheraCare Mood Tracking"

vendor\bin\phpunit tests\ --testdox --colors=always

echo.
echo ========================================
echo    Test Suite Complete!
echo ========================================
echo.
pause
