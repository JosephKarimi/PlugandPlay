<?php
// api/get_products.php - Fetch and return product data as JSON
header('Content-Type: application/json');

// Adjust paths to include database and helpers
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/helpers.php';

// Query all products
$query = "SELECT id, name, price, image FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$products = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = [
            'id' => $row['id'],
            'name' => sanitize($row['name']),
            'price' => $row['price'],
            'image' => $row['image']
        ];
    }
    echo json_encode(['status' => 'success', 'products' => $products]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No products found.']);
}
?>
