<?php include 'includes/header.php'; ?>

<section class="shop-hero">
  <div class="container">
    <h1>Shop Our Accessories</h1>
    <p>Find premium laptop and phone accessories tailored for Kenya — quality, style, and fast delivery.</p>
  </div>
</section>

<section class="shop-page">
  <div class="shop-controls">
    <input type="text" placeholder="Search products..." class="shop-search">
    <select class="shop-filter">
      <option value="">All Categories</option>
      <option value="laptops">Laptop Accessories</option>
      <option value="phones">Phone Accessories</option>
      <option value="others">Other Accessories</option>
    </select>
  </div>

  <div class="shop-grid">
    <!-- Example Product Cards -->
    <?php
    // Example loop (replace with database query later)
    $products = [
      ["name"=>"Laptop Bag", "price"=>3500, "img"=>"assets/img/sample1.png"],
      ["name"=>"Wireless Mouse", "price"=>1200, "img"=>"assets/img/sample2.png"],
      ["name"=>"Phone Charger", "price"=>800, "img"=>"assets/img/sample3.png"],
      ["name"=>"USB-C Hub", "price"=>2200, "img"=>"assets/img/sample4.png"]
    ];
    foreach($products as $p): ?>
      <div class="shop-card">
        <img src="<?= $p['img']; ?>" alt="<?= htmlspecialchars($p['name']); ?>">
        <h3><?= htmlspecialchars($p['name']); ?></h3>
        <p class="price">KES <?= number_format($p['price']); ?></p>
        <button class="btn-primary">Add to Cart</button>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
