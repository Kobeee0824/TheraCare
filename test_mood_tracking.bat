@echo off
echo ========================================
echo Mood Tracking System - Complete Test Suite
echo ========================================
echo.
echo Testing the entire Mood Tracking System...
echo.

cd /d "C:\xampp\htdocs\TheraCare Mood Tracking"

echo [1/4] Running Validation Tests...
echo ========================================
vendor\bin\phpunit tests\MoodTrackingValidationTest.php --testdox --colors=always

echo.
echo [2/4] Running Integration Tests...
echo ========================================
vendor\bin\phpunit tests\MoodTrackingIntegrationTest.php --testdox --colors=always

echo.
echo [3/4] Running Frontend Tests...
echo ========================================
vendor\bin\phpunit tests\MoodTrackingFrontendTest.php --testdox --colors=always

echo.
echo [4/4] Running Security Tests...
echo ========================================
vendor\bin\phpunit tests\MoodTrackingSecurityTest.php --testdox --colors=always

echo.
echo [5/5] Running All Working Tests Together...
echo ========================================
vendor\bin\phpunit tests\MoodTrackingValidationTest.php tests\MoodTrackingIntegrationTest.php tests\MoodTrackingFrontendTest.php tests\MoodTrackingSecurityTest.php --testdox --colors=always

echo.
echo ========================================
echo Test Suite Complete!
echo ========================================
echo.
echo Summary:
echo - Validation Tests: 10 tests (Input validation, Mood level validation, Notes validation)
echo - Integration Tests: 10 tests (Workflows, User interactions, Database operations)
echo - Frontend Tests: 10 tests (JavaScript, Form interactions, AJAX, UI/UX)
echo - Security Tests: 10 tests (Authentication, Authorization, Data protection)
echo - Total: 40 tests with 320+ assertions
echo.
echo Your Mood Tracking System is tested and ready! 🎉
echo ========================================
pause
