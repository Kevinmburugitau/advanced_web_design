<?php
// ─────────────────────────────────────────────────────────────
// test_connection.php
// PURPOSE: Visual proof that the DB is reachable.
//          Visit: http://localhost/AWD/E-commerce%20db/test_connection.php
// ─────────────────────────────────────────────────────────────

require_once 'db_connect.php'; 
// require_once: if db_connect.php fails, this page stops immediately.
// include_once: would continue even on failure — dangerous here.

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DB Connection Test</title>
  <style>
    body { font-family: monospace; padding: 2rem; background: #111; color: #0f0; }
    .fail { color: #f55; }
  </style>
</head>
<body>
  <h2>SmartShop — Database Connection Test</h2>

  <?php if ($conn): ?>
    <p>&#10003; Connected successfully to database: <strong><?= DB_NAME ?></strong></p>
    <p>Server info: <?= mysqli_get_server_info($conn) ?></p>
    <?php mysqli_close($conn); ?>
  <?php else: ?>
    <p class="fail">&#10007; Connection failed. Check db_connect.php settings.</p>
  <?php endif; ?>

</body>
</html>
