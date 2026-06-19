<?php
require_once __DIR__ . '/includes/nav.php';
require_once __DIR__ . '/../E-commerce db/db_connect.php';

$category_id = (int) ($_GET['category'] ?? 0);
$search      = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';

// Build query dynamically based on filters
$sql    = "SELECT p.*, c.name as category_name 
           FROM products p 
           JOIN categories c ON p.category_id = c.id
           WHERE p.is_active = 1";
$params = [];
$types  = '';

if ($category_id > 0) {
    $sql    .= " AND p.category_id = ?";
    $params[] = $category_id;
    $types   .= 'i';
}
if (!empty($search)) {
    $sql    .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $like     = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $types   .= 'ss';
}
$sql .= " ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Fetch categories for filter bar
$cats = $conn->query("SELECT * FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SmartShop – Products</title>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
<?php require_once __DIR__ . '/includes/nav.php'; ?>

<main class="container">
  <div class="products-header">
    <h1>Our Products</h1>

    <!-- Search bar -->
    <form method="GET" class="search-form">
      <input type="text" name="search" placeholder="Search products..."
             value="<?= htmlspecialchars($search) ?>"/>
      <button type="submit">🔍</button>
    </form>
  </div>

  <!-- Category filters -->
  <div class="category-filters">
    <a href="products.php" class="filter-btn <?= $category_id === 0 ? 'active' : '' ?>">
      All
    </a>
    <?php while ($cat = $cats->fetch_assoc()): ?>
    <a href="products.php?category=<?= $cat['id'] ?>"
       class="filter-btn <?= $category_id === (int)$cat['id'] ? 'active' : '' ?>">
      <?= htmlspecialchars($cat['name']) ?>
    </a>
    <?php endwhile; ?>
  </div>

  <!-- Product grid -->
  <div class="products-grid">
    <?php if ($products->num_rows === 0): ?>
      <p class="no-results">No products found.</p>
    <?php endif; ?>

    <?php while ($p = $products->fetch_assoc()): ?>
    <div class="product-card">
      <div class="product-image">
        <?php if ($p['image_url']): ?>
          <img src="<?= htmlspecialchars($p['image_url']) ?>"
               alt="<?= htmlspecialchars($p['name']) ?>"/>
        <?php else: ?>
          <div class="image-placeholder">🛍</div>
        <?php endif; ?>
      </div>

      <div class="product-info">
        <span class="product-category"><?= htmlspecialchars($p['category_name']) ?></span>
        <h3 class="product-name">
          <a href="product.php?id=<?= $p['id'] ?>">
            <?= htmlspecialchars($p['name']) ?>
          </a>
        </h3>
        <p class="product-price">KSh <?= number_format($p['price'], 2) ?></p>
        <p class="product-stock">
          <?= $p['stock_qty'] > 0 
              ? "✅ In stock ({$p['stock_qty']})" 
              : "❌ Out of stock" ?>
        </p>

        <?php if ($p['stock_qty'] > 0): ?>
        <button class="btn-add-cart btn-primary"
                data-product-id="<?= $p['id'] ?>"
                data-product-name="<?= htmlspecialchars($p['name']) ?>">
          Add to Cart
        </button>
        <?php endif; ?>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</main>

<div class="toast" id="toast"></div>
<script src="js/cart.js"></script>
</body>
</html>
