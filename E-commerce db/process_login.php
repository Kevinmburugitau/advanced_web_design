<?php
session_start();

// Already logged in — no need to see login page
if (isset($_SESSION['user_id'])) {
    header('Location: /AWD/E-commerce%20platform/dashboard.php');
    exit;
}

require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Method not allowed.');
}

$email    = filter_input(INPUT_POST, 'email',    FILTER_SANITIZE_EMAIL);
$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);

$errors = [];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (empty($password)) {
    $errors[] = 'Password is required.';
}

if (!empty($errors)) {
    $_SESSION['errors']    = $errors;
    $_SESSION['old_email'] = $email;
    header('Location: /AWD/E-commerce%20platform/login.php');
    exit;
}

// Look up user by email
$stmt = $conn->prepare(
    "SELECT id, first_name, last_name, email, password, role 
     FROM users WHERE email = ?"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Vague message on purpose — don't tell attacker which part was wrong
    $_SESSION['errors'] = ['Invalid email or password.'];
    header('Location: /AWD/E-commerce%20platform/login.php');
    exit;
}

$user = $result->fetch_assoc();

// password_verify() compares plaintext against bcrypt hash
if (!password_verify($password, $user['password'])) {
    $_SESSION['errors'] = ['Invalid email or password.'];
    header('Location: /AWD/E-commerce%20platform/login.php');
    exit;
}

// ── Credentials valid — create session ──
$_SESSION['user_id']    = $user['id'];
$_SESSION['user_name']  = $user['first_name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role']  = $user['role'];

$stmt->close();
mysqli_close($conn);

// Route by role
if ($user['role'] === 'admin') {
    header('Location: /AWD/E-commerce%20platform/dashboard.php');
} else {
    header('Location: /AWD/E-commerce%20platform/dashboard.php');
}
exit;
?>
