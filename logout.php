<?php
// Start the session to access session variables
session_start();

// Remove all session variables 
session_unset();

// Destroy the session completely
session_destroy();

// Redirect the user to the homepage (index.html) after logout
header("Location: index.html");
exit(); // no further code runs
?>
