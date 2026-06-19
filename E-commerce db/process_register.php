<?php

//Display errors
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db_connect.php';

// Only accept POST requests — reject direct browser visits
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Method not allowed.');
}

// ── 1. Collect & sanitise input ───────────────────────────────
// filter_input strips dangerous characters before we even look at the value
$first_name = filter_input(INPUT_POST, 'first_name' , FILTER_SANITIZE_SPECIAL_CHARS);
$last_name = filter_input(INPUT_POST, 'last_name' , FILTER_SANITIZE_SPECIAL_CHARS);
$email    = filter_input(INPUT_POST, 'email',    FILTER_SANITIZE_EMAIL);
$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);

// ── 2. Server-side validation (mirrors your JS — never skip this) ─
$errors = [];

// Email: valid format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format.';
}

// Name: real name format (not empty, no digits/special chars)
if (!preg_match('/^[A-Za-z\s]{2,50}$/', $first_name)) {
    $errors[] = 'First name must be 2-50 characters and contain only letters and spaces.';
}
if (!preg_match('/^[A-Za-z\s]{2,50}$/', $last_name)) {
    $errors[] = 'Last name must be 2-50 characters and contain only letters and spaces.';
}




// Password: min 8 chars AND at least one digit
if (strlen($password) < 8 || !preg_match('/[0-9]/', $password)) {
    $errors[] = 'Password must be 8+ characters and include a number.';
}

if (!empty($errors)) {
    // Send errors back — in a real app this would redirect with session flash messages
    echo '<ul>';
    foreach ($errors as $e) echo "<li>⚠ $e</li>";
    echo '</ul>';
    exit;
}

// ── 3. Hash the password — NEVER store plaintext ─────────────
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);
// PASSWORD_BCRYPT is currently the recommended algorithm.
// password_hash() also generates the salt automatically.

// ── 4. Insert using a prepared statement ─────────────────────

$stmt = $conn->prepare("INSERT INTO users (first_name,last_name,email, password) VALUES (?,?,?, ?)");
$stmt->bind_param("ssss", $first_name,$last_name,$email, $hashedPassword); // "ss" = two strings

if ($stmt->execute()) {
    $_SESSION['success'] = 'Account created! Please login.';
    header('Location: /AWD/E-commerce%20platform/login.php');
    exit;
} else {
    $_SESSION['errors'] = ['Email already registered or server error: ' . $stmt->error];
    header('Location: /AWD/E-commerce%20platform/register.php');
    exit;
}

$stmt->close();
mysqli_close($conn);
?>
