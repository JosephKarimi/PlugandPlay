<?php
// api/update_cart.php - Update cart item quantities
session_start();
header('Content-Type: application/json');

// Check for required POST data
if (!isset($_POST['product_id'], $_POST['quantity'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    exit;
}

$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);

// Validate values
if ($product_id <= 0 || $quantity < 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid product or quantity.']);
    exit;
}

// Ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// If quantity is zero, remove the item
if ($quantity === 0) {
    unset($_SESSION['cart'][$product_id]);
    echo json_encode(['status' => 'success', 'message' => 'Item removed from cart.', 'cart' => $_SESSION['cart']]);
    exit;
}

// If the item exists in the cart, update its quantity
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    echo json_encode(['status' => 'success', 'message' => 'Cart updated.', 'cart' => $_SESSION['cart']]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Item not found in cart.']);
}
?>
