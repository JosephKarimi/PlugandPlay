<?php include 'includes/header.php'; ?>

<section class="cart-hero">
  <div class="container">
    <h1>Your Shopping Cart</h1>
    <p>Review your selected items and proceed to checkout.</p>
  </div>
</section>

<section class="cart-page">
  <div class="cart-grid">
    <!-- CART ITEMS -->
    <div class="cart-items">
      <h2>Items in Your Cart</h2>
      <?php if (!empty($_SESSION['cart'])): ?>
        <table class="cart-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($_SESSION['cart'] as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item['name']); ?></td>
                <td>KES <?= number_format($item['price']); ?></td>
                <td><?= (int)$item['quantity']; ?></td>
                <td>KES <?= number_format($item['price'] * $item['quantity']); ?></td>
                <td>
                  <form action="remove_from_cart.php" method="POST">
                    <input type="hidden" name="id" value="<?= $item['id']; ?>">
                    <button type="submit" class="btn-remove">Remove</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="cart-summary">
          <p><strong>Subtotal:</strong> KES <?= number_format(array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $_SESSION['cart']))); ?></p>
          <a href="checkout.php" class="btn-primary">Proceed to Checkout</a>
        </div>
      <?php else: ?>
        <p class="empty-cart">Your cart is empty. <a href="shop.php">Browse products</a> to add some!</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
