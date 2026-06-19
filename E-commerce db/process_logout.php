<?php
session_start();
session_unset();    // Clear all session variables
session_destroy();  // Destroy the session on the server
header('Location: /AWD/E-commerce%20platform/login.php');
exit;
?>
