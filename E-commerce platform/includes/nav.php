<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? '';
?>
<nav class="navbar">
  <a class="nav-brand" href="/AWD/E-commerce%20platform/index.php">
    🛍 SmartShop
  </a>

  <ul class="nav-links">
    <li><a href="/AWD/E-commerce%20platform/products.php">Products</a></li>

    <?php if ($logged_in): ?>
      <li>
        <a href="/AWD/E-commerce%20platform/cart.php" class="nav-cart">
          🛒 Cart <span class="cart-badge" id="cartBadge">0</span>
        </a>
      </li>
      <li><a href="/AWD/E-commerce%20platform/dashboard.php">Hi, <?= htmlspecialchars($user_name) ?></a></li>
      <li><a href="/AWD/E-commerce%20db/process_logout.php" class="btn-logout">Logout</a></li>
    <?php else: ?>
      <li><a href="/AWD/E-commerce%20platform/login.php">Login</a></li>
      <li><a href="/AWD/E-commerce%20platform/register.php" class="btn-register">Register</a></li>
    <?php endif; ?>
  </ul>
</nav>

<?php if ($logged_in): ?>
<script>
  // Update cart badge on every page load
  fetch('/AWD/E-commerce%20db/process_cart.php?action=count')
    .then(r => r.json())
    .then(data => {
      const badge = document.getElementById('cartBadge');
      if (badge) badge.textContent = data.count;
    });
</script>
<?php endif; ?>
