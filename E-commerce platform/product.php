<?php
require_once __DIR__ . '/../E-commerce db/db_connect.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /AWD/E-commerce%20platform/products.php');
    exit;
}

$stmt = $conn->prepare(
    "SELECT p.*, c.name as category_name 
     FROM products p JOIN categories c ON p.category_id = c.id
     WHERE p.id = ? AND p.is_active = 1"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: /AWD/E-commerce%20platform/products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SmartShop – <?= htmlspecialchars($product['name']) ?></title>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
<?php require_once __DIR__ . '/includes/nav.php'; ?>

<main class="container">
  <a href="/AWD/E-commerce%20platform/products.php" class="back-link">← Back to Products</a>

  <div class="product-detail">
    <div class="product-detail-image">
      <?php if ($product['image_url']): ?>
        <img src="<?= htmlspecialchars($product['image_url']) ?>"
             alt="<?= htmlspecialchars($product['name']) ?>"/>
      <?php else: ?>
        <div class="image-placeholder large">🛍</div>
      <?php endif; ?>
    </div>

    <div class="product-detail-info">
      <span class="product-category"><?= htmlspecialchars($product['category_name']) ?></span>
      <h1><?= htmlspecialchars($product['name']) ?></h1>
      <p class="product-detail-price">KSh <?= number_format($product['price'], 2) ?></p>
      <p class="product-detail-desc"><?= htmlspecialchars($product['description']) ?></p>

      <div class="quantity-wrapper">
        <label for="qty">Quantity</label>
        <div class="qty-controls">
          <button type="button" id="qtyMinus">−</button>
          <input type="number" id="qty" value="1" min="1"
                 max="<?= $product['stock_qty'] ?>"/>
          <button type="button" id="qtyPlus">+</button>
        </div>
        <small><?= $product['stock_qty'] ?> available</small>
      </div>

      <?php if ($product['stock_qty'] > 0): ?>
      <button class="btn-primary btn-add-cart"
              id="addToCartBtn"
              data-product-id="<?= $product['id'] ?>"
              data-product-name="<?= htmlspecialchars($product['name']) ?>">
        🛒 Add to Cart
      </button>
      <?php else: ?>
      <button class="btn-primary" disabled>Out of Stock</button>
      <?php endif; ?>
    </div>
  </div>
</main>

<div class="toast" id="toast"></div>
<script src="js/cart.js"></script>
<script>
  // Quantity controls for product detail page
  const qtyInput = document.getElementById('qty');
  const max = <?= $product['stock_qty'] ?>;

  document.getElementById('qtyMinus').addEventListener('click', () => {
    if (qtyInput.value > 1) qtyInput.value--;
  });
  document.getElementById('qtyPlus').addEventListener('click', () => {
    if (qtyInput.value < max) qtyInput.value++;
  });

  // Override add-to-cart to include quantity from input
  document.getElementById('addToCartBtn').addEventListener('click', () => {
    addToCart(<?= $product['id'] ?>, '<?= htmlspecialchars($product['name']) ?>', parseInt(qtyInput.value));
  });
</script>
</body>
</html>
