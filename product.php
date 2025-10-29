<?php
session_start();
include 'includes/helpers.php';
include 'includes/db.php';

// Get product ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid product ID.');
}
$product_id = intval($_GET['id']);

// Fetch product from database
$stmt = $conn->prepare("SELECT id, name, price, description, image FROM products WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Product not found.');
}

$product = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= sanitize($product['name']) ?> - Plug & Play Accessories</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
<header>
<h1><?= sanitize($product['name']) ?></h1>
<a href="index.php">Back to Shop</a>
</header>

<main class="product-details-container">
  <div class="product-image">
    <img src="<?= sanitize($product['image']) ?>" alt="<?= sanitize($product['name']) ?>">
  </div>
  <div class="product-info">
    <h2><?= sanitize($product['name']) ?></h2>
    <p class="product-price">KES <?= number_format($product['price'], 2) ?></p>
    <p class="product-description"><?= nl2br(sanitize($product['description'])) ?></p>

    <form method="POST" action="add_to_cart.php">
      <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
      <label for="quantity">Quantity:</label>
      <input type="number" id="quantity" name="quantity" value="1" min="1">
      <button typ
