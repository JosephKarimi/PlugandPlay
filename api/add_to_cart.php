<?php
// add_to_cart.php - Handles adding items to the shopping cart
session_start();
include 'db.php';
include 'helpers.php';

// Check if product ID and quantity are provided
if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Fetch product details from database
    $query = "SELECT id, name, price FROM products WHERE id = $product_id LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);

        // Initialize cart if not set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if product already exists in cart
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity
            ];
        }

        echo json_encode([
            'status' => 'success',
            'message' => $product['name'] . ' added to cart!',
            'cart' => $_SESSION['cart']
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Product not found.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
