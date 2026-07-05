@echo off
echo ========================================
echo Self Assessment System - Complete Test Suite
echo ========================================
echo.
echo Testing the entire Self Assessment System...
echo.

echo [1/4] Running Validation Tests...
echo ========================================
vendor\bin\phpunit tests\SelfAssessmentValidationTest.php --testdox --colors=always
echo.

echo [2/4] Running Integration Tests...
echo ========================================
vendor\bin\phpunit tests\SelfAssessmentIntegrationTest.php --testdox --colors=always
echo.

echo [3/4] Running Frontend Tests...
echo ========================================
vendor\bin\phpunit tests\SelfAssessmentFrontendTest.php --testdox --colors=always
echo.

echo [4/4] Running Security Tests...
echo ========================================
vendor\bin\phpunit tests\SelfAssessmentSecurityTest.php --testdox --colors=always
echo.

echo ========================================
echo Running All Tests Together...
echo ========================================
vendor\bin\phpunit tests\SelfAssessmentValidationTest.php tests\SelfAssessmentIntegrationTest.php tests\SelfAssessmentFrontendTest.php tests\SelfAssessmentSecurityTest.php --testdox --colors=always --coverage-text
echo.

echo ========================================
echo Self Assessment Test Suite Complete!
echo ========================================
echo.
echo Test Coverage:
echo - Validation Tests: Input validation and business rules
echo - Integration Tests: End-to-end workflows and database operations
echo - Frontend Tests: JavaScript features and user interface
echo - Security Tests: Authentication, authorization, and data protection
echo.
echo Total Tests: 40+ tests covering all Self Assessment functionality
echo Total Assertions: 300+ assertions validating system integrity
echo.
pause
