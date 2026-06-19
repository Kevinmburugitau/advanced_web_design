<?php
// Include this at the top of any page that requires login.
// If not logged in, user is redirected to login page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: /AWD/E-commerce%20platform/login.php');
    exit;
}
?>
