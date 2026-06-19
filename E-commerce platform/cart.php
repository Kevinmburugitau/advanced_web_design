<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../E-commerce db/db_connect.php';

// Get user's cart items
$stmt = $conn->prepare(
    "SELECT ci.product_id, ci.quantity, p.name, p.price, p.image_url, p.stock_qty,
            (ci.quantity * p.price) as subtotal
     FROM cart c
     JOIN cart_items ci ON c.id = ci.cart_id
     JOIN products p    ON ci.product_id = p.id
     WHERE c.user_id = ?"
);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$items = $stmt->get_result();

$cart_items = [];
$grand_total = 0;
while ($row = $items->fetch_assoc()) {
    $cart_items[]  = $row;
    $grand_total  += $row['subtotal'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SmartShop – Cart</title>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
<?php require_once __DIR__ . '/includes/nav.php'; ?>

<main class="container">
  <h1>Your Cart</h1>

  <?php if (empty($cart_items)): ?>
    <div class="empty-cart">
      <p>Your cart is empty.</p>
      <a href="/AWD/E-commerce%20platform/products.php" class="btn-primary">Start Shopping</a>
    </div>

  <?php else: ?>
  <div class="cart-layout">

    <!-- Cart items -->
    <div class="cart-items" id="cartItems">
      <?php foreach ($cart_items as $item): ?>
      <div class="cart-item" id="item-<?= $item['product_id'] ?>">
        <div class="cart-item-image">
          <?php if ($item['image_url']): ?>
            <img src="<?= htmlspecialchars($item['image_url']) ?>"
                 alt="<?= htmlspecialchars($item['name']) ?>"/>
          <?php else: ?>
            <div class="image-placeholder small">🛍</div>
          <?php endif; ?>
        </div>

        <div class="cart-item-details">
          <h4><?= htmlspecialchars($item['name']) ?></h4>
          <p class="cart-item-price">
            KSh <?= number_format($item['price'], 2) ?>
          </p>
        </div>

        <div class="cart-item-qty">
          <button class="qty-btn"
                  onclick="updateCart(<?= $item['product_id'] ?>, <?= $item['quantity'] - 1 ?>)">
            −
          </button>
          <span class="qty-display" id="qty-<?= $item['product_id'] ?>">
            <?= $item['quantity'] ?>
          </span>
          <button class="qty-btn"
                  onclick="updateCart(<?= $item['product_id'] ?>, <?= $item['quantity'] + 1 ?>)"
                  <?= $item['quantity'] >= $item['stock_qty'] ? 'disabled' : '' ?>>
            +
          </button>
        </div>

        <div class="cart-item-subtotal" id="subtotal-<?= $item['product_id'] ?>">
          KSh <?= number_format($item['subtotal'], 2) ?>
        </div>

        <button class="btn-remove"
                onclick="removeFromCart(<?= $item['product_id'] ?>)">
          🗑
        </button>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Order summary -->
    <div class="cart-summary">
      <h3>Order Summary</h3>
      <div class="summary-row">
        <span>Subtotal</span>
        <span id="grandTotal">KSh <?= number_format($grand_total, 2) ?></span>
      </div>
      <div class="summary-row">
        <span>Shipping</span>
        <span>Free</span>
      </div>
      <div class="summary-row total">
        <span>Total</span>
        <span id="grandTotalFinal">KSh <?= number_format($grand_total, 2) ?></span>
      </div>
      <button class="btn-primary btn-checkout" onclick="alert('Checkout coming in Week 9!')">
        Proceed to Checkout
      </button>
    </div>

  </div>
  <?php endif; ?>
</main>

<div class="toast" id="toast"></div>
<script src="js/cart.js"></script>
</body>
</html>
