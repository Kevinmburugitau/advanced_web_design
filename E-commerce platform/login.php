<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: /AWD/E-commerce%20platform/dashboard.php');
    exit;
}
$errors    = $_SESSION['errors']    ?? [];
$old_email = $_SESSION['old_email'] ?? '';
unset($_SESSION['errors'], $_SESSION['old_email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SmartShop – Login</title>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
<?php require_once __DIR__ . '/includes/nav.php'; ?>

<div class="auth-wrapper">
  <div class="card">
    <h2>Login to Your Account</h2>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <?php foreach ($errors as $e): ?>
          <p><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form id="loginForm"
          action="../E-commerce%20db/process_login.php"
          method="POST"
          novalidate>

      <div class="field">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               placeholder="you@example.com"
               value="<?= htmlspecialchars($old_email) ?>"/>
        <span class="error" id="emailError"></span>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" id="password" name="password"
                 placeholder="Your password"/>
          <button type="button" id="togglePassword">👁</button>
        </div>
        <span class="error" id="passwordError"></span>
      </div>

      <button type="submit">Login</button>
      <p class="auth-switch">
        Don't have an account? 
        <a href="/AWD/E-commerce%20platform/register.php">Register here</a>
      </p>
    </form>
  </div>
</div>

<script src="js/validate.js"></script>
</body>
</html>
