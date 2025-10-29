<?php
// checkout.php - Checkout page for Plug & Play Accessories
session_start();
include 'includes/helpers.php';
include 'includes/db.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;

// Calculate total
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);

    if ($name && $phone && $address && $total > 0) {
        // Save order to database
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, total_amount) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $name, $phone, $address, $total);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        // Save order items
        foreach ($cart as $item) {
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            $stmt->execute();
        }

        // Clear cart
        $_SESSION['cart'] = [];

        $success_message = "Order placed successfully! Please proceed with payment.";
    } else {
        $error_message = "Please fill in all fields and ensure your cart is not empty.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - Plug & Play Accessories</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
  <header>
    <h1>Checkout</h1>
  </header>

  <main class="checkout-container">
    <?php if (!empty($success_message)): ?>
      <p class="success"><?= $success_message ?></p>
      <a href="index.php" class="btn">Back to Home</a>
    <?php else: ?>
      <?php if (!empty($error_message)): ?>
        <p class="error"><?= $error_message ?></p>
      <?php endif; ?>

      <h2>Your Cart</h2>
      <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
      <?php else: ?>
        <table class="cart-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $item): ?>
              <tr>
                <td><?= sanitize($item['name']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= formatCurrency($item['price']) ?></td>
                <td><?= formatCurrency($item['price'] * $item['quantity']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p class="total"><strong>Total: </strong><?= formatCurrency($total) ?></p>

        <h2>Shipping Details</h2>
        <form method="POST" action="checkout.php" class="checkout-form">
          <label for="name">Full Name:</label>
          <input type="text" id="name" name="name" required>

          <label for="phone">Phone Number:</label>
          <input type="text" id="phone" name="phone" required>

          <label for="address">Address:</label>
          <textarea id="address" name="address" required></textarea>

          <button type="submit" class="btn">Place Order</button>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <footer>
    <p>&copy; <?= date("Y") ?> Plug & Play Accessories</p>
  </footer>
</body>
</html>
