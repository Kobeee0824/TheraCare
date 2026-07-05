@echo off
echo ========================================
echo Testing Updated TheraCare System
echo ========================================
echo.

echo Running Community Blog Database Tests...
vendor\bin\phpunit tests\CommunityBlogDatabaseTest.php --testdox
echo.

echo Running Community Blog AJAX Tests...
vendor\bin\phpunit tests\CommunityBlogAJAXTest.php --testdox
echo.

echo Running Appointment System Tests...
vendor\bin\phpunit tests\AppointmentSystemTest.php --testdox
echo.

echo Running All Community Blog Tests...
vendor\bin\phpunit tests\CommunityBlog*.php --testdox
echo.

echo ========================================
echo Test Summary Complete
echo ========================================
pause
