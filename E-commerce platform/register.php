<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: /AWD/E-commerce%20platform/dashboard.php');
    exit;
}
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SmartShop – Register</title>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
<?php require_once __DIR__ . '/includes/nav.php'; ?>

<div class="auth-wrapper">
  <div class="card">
    <h2>Create Your Account</h2>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <?php foreach ($errors as $e): ?>
          <p><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form id="registerForm"
          action="../E-commerce%20db/process_register.php"
          method="POST"
          novalidate>

      <div class="field">
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" placeholder="John"/>
        <span class="error" id="first_nameError"></span>
      </div>

      <div class="field">
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" placeholder="Doe"/>
        <span class="error" id="last_nameError"></span>
      </div>

      <div class="field">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com"/>
        <span class="error" id="emailError"></span>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" id="password" name="password"
                 placeholder="Min 8 chars, 1 number"/>
          <button type="button" id="togglePassword">👁</button>
        </div>
        <div id="strengthBar"><div id="strengthFill"></div></div>
        <small id="strengthLabel">Password strength: —</small>
        <span class="error" id="passwordError"></span>
      </div>

      <button type="submit">Create Account</button>
      <p class="auth-switch">
        Already have an account? 
        <a href="/AWD/E-commerce%20platform/login.php">Login here</a>
      </p>
    </form>
  </div>
</div>

<script src="js/validate.js"></script>
</body>
</html>
