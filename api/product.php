<?php
// api/product.php - Fetch details for a single product
header('Content-Type: application/json');

// Include DB and helpers
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/helpers.php';

// Validate and sanitize product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid product ID.']);
    exit;
}

$product_id = intval($_GET['id']);

// Query product details
$query = "SELECT id, name, price, description, image FROM products WHERE id = $product_id LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);

    // Sanitize and prepare response
    $data = [
        'id' => $product['id'],
        'name' => sanitize($product['name']),
        'price' => $product['price'],
        'description' => sanitize($product['description']),
        'image' => $product['image']
    ];

    echo json_encode(['status' => 'success', 'product' => $data]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Product not found.']);
}
?>
