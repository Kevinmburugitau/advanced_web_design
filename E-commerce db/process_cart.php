<?php
session_start();
header('Content-Type: application/json'); // This file only returns JSON

require_once 'db_connect.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action  = $_POST['action'] ?? $_GET['action'] ?? '';

// ── Helper: get or create a cart for this user ──────────────
function getOrCreateCart($conn, $user_id) {
    $stmt = $conn->prepare("SELECT id FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_assoc()['id'];
    }

    // No cart yet — create one
    $stmt = $conn->prepare("INSERT INTO cart (user_id) VALUES (?)");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $conn->insert_id;
}

// ── Helper: get cart item count ──────────────────────────────
function getCartCount($conn, $cart_id) {
    $stmt = $conn->prepare(
        "SELECT COALESCE(SUM(quantity), 0) as total FROM cart_items WHERE cart_id = ?"
    );
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['total'];
}

switch ($action) {

    // ── ADD item to cart ─────────────────────────────────────
    case 'add':
        $product_id = (int) ($_POST['product_id'] ?? 0);
        $quantity   = (int) ($_POST['quantity']   ?? 1);

        if ($product_id <= 0 || $quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product.']);
            exit;
        }

        // Check product exists and has stock
        $stmt = $conn->prepare(
            "SELECT id, stock_qty FROM products WHERE id = ? AND is_active = 1"
        );
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();

        if (!$product || $product['stock_qty'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Product unavailable.']);
            exit;
        }

        $cart_id = getOrCreateCart($conn, $user_id);

        // ON DUPLICATE KEY: if item already in cart, increment quantity
        $stmt = $conn->prepare(
            "INSERT INTO cart_items (cart_id, product_id, quantity) 
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)"
        );
        $stmt->bind_param("iii", $cart_id, $product_id, $quantity);
        $stmt->execute();

        echo json_encode([
            'success'    => true,
            'message'    => 'Added to cart.',
            'cart_count' => getCartCount($conn, $cart_id)
        ]);
        break;

    // ── UPDATE quantity ──────────────────────────────────────
    case 'update':
        $product_id = (int) ($_POST['product_id'] ?? 0);
        $quantity   = (int) ($_POST['quantity']   ?? 0);
        $cart_id    = getOrCreateCart($conn, $user_id);

        if ($quantity <= 0) {
            // Quantity set to 0 — remove the item
            $stmt = $conn->prepare(
                "DELETE FROM cart_items WHERE cart_id = ? AND product_id = ?"
            );
            $stmt->bind_param("ii", $cart_id, $product_id);
        } else {
            $stmt = $conn->prepare(
                "UPDATE cart_items SET quantity = ? 
                 WHERE cart_id = ? AND product_id = ?"
            );
            $stmt->bind_param("iii", $quantity, $cart_id, $product_id);
        }
        $stmt->execute();

        // Recalculate total
        $stmt = $conn->prepare(
            "SELECT COALESCE(SUM(ci.quantity * p.price), 0) as total
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.cart_id = ?"
        );
        $stmt->bind_param("i", $cart_id);
        $stmt->execute();
        $total = $stmt->get_result()->fetch_assoc()['total'];

        echo json_encode([
            'success'    => true,
            'cart_count' => getCartCount($conn, $cart_id),
            'new_total'  => number_format($total, 2)
        ]);
        break;

    // ── REMOVE item ──────────────────────────────────────────
    case 'remove':
        $product_id = (int) ($_POST['product_id'] ?? 0);
        $cart_id    = getOrCreateCart($conn, $user_id);

        $stmt = $conn->prepare(
            "DELETE FROM cart_items WHERE cart_id = ? AND product_id = ?"
        );
        $stmt->bind_param("ii", $cart_id, $product_id);
        $stmt->execute();

        echo json_encode([
            'success'    => true,
            'cart_count' => getCartCount($conn, $cart_id)
        ]);
        break;

    // ── GET cart count (for nav badge) ───────────────────────
    case 'count':
        $cart_id = getOrCreateCart($conn, $user_id);
        echo json_encode(['count' => getCartCount($conn, $cart_id)]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}

mysqli_close($conn);
?>
