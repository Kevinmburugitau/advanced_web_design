<?php
// ─────────────────────────────────────────────────────────────
// db_connect.php
// PURPOSE: One place for all connection settings.
//          Other PHP files *include* this — they never repeat it.
// LAMPP defaults on Kali: host=localhost, user=root, pass=""
// ─────────────────────────────────────────────────────────────

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // LAMPP default — change if you set a root password
define('DB_NAME', 'E-commerce'); // Your exact database name (hyphen is fine with backticks)

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    // During development, show the real error.
    // In production you'd log this and show a generic message.
    die(json_encode([
        'status'  => 'error',
        'message' => 'DB connection failed: ' . mysqli_connect_error()
    ]));
}

// If we reach this line, $conn is a live database handle.
// Files that include this script get $conn ready to use.
?>
