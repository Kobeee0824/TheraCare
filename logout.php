<?php
session_start();

// Destroy the session to log out the user
session_unset();
session_destroy();

// Redirect back to the landing page
header("Location: landing.php"); // Change the filename if necessary
exit();
?>
