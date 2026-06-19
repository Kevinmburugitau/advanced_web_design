<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../E-commerce db/db_connect.php';

// Fetch recent orders for this user
$stmt = $conn->prepare(
    "SELECT id, status, total_amount, created_at 
     FROM orders WHERE user_id = ? 
     ORDER BY created_at DESC LIMIT 5"
);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SmartShop – Dashboard</title>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
<?php require_once __DIR__ . '/includes/nav.php'; ?>

<main class="container">
  <div class="dashboard-header">
    <h1>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>! 👋</h1>
    <p>Here's what's happening with your account.</p>
  </div>

  <div class="dashboard-grid">

    <div class="dash-card">
      <h3>Quick Actions</h3>
      <a href="/AWD/E-commerce%20platform/products.php" class="btn-primary">Browse Products</a>
      <a href="/AWD/E-commerce%20platform/cart.php" class="btn-secondary">View Cart</a>
    </div>

    <div class="dash-card">
      <h3>Recent Orders</h3>
      <?php if ($orders->num_rows === 0): ?>
        <p class="muted">No orders yet. 
          <a href="/AWD/E-commerce%20platform/products.php">Start shopping!</a>
        </p>
      <?php else: ?>
        <table class="orders-table">
          <thead>
            <tr><th>Order #</th><th>Status</th><th>Total</th><th>Date</th></tr>
          </thead>
          <tbody>
            <?php while ($order = $orders->fetch_assoc()): ?>
            <tr>
              <td>#<?= $order['id'] ?></td>
              <td><span class="badge badge-<?= $order['status'] ?>">
                <?= ucfirst($order['status']) ?>
              </span></td>
              <td>KSh <?= number_format($order['total_amount'], 2) ?></td>
              <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

  </div>
</main>

</body>
</html>
