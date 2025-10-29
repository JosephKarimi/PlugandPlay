<?php include 'includes/header.php'; ?>

<?php
// index.php – Revamped Homepage
?>
<!DOCTYPE html>
<html lang="en">

  <!-- HERO (Compact) -->
<section class="hero-section">
  <div class="hero-overlay"></div>
  <div class="hero-content clean-hero">
    <h1>Your Must-Have Tech Accessories, Right Here.</h1>
    <p>Shop premium accessories—fast delivery, unbeatable value.</p>
    <a href="shop.php"><button class="hero-btn">Shop Now</button></a>
  </div>
</section>
</section>

  <!-- FEATURED PRODUCTS -->
  <section class="featured-products">
    <div class="section-header">
      <h2>Trending Products</h2>
      <p>Popular items customers are buying right now.</p>
    </div>
    <div class="product-grid">
      <?php
      // Example placeholders – replace with DB or dynamic content
      $products = [
        ['img'=>'assets/img/sample1.png','name'=>'Laptop Bag','price'=>'Kes 2500'],
        ['img'=>'assets/img/sample2.png','name'=>'Wireless Mouse','price'=>'Kes 1500'],
        ['img'=>'assets/img/sample3.png','name'=>'Fast Charger','price'=>'Kes 1000'],
        ['img'=>'assets/img/sample4.png','name'=>'Wireless Keyboard','price'=>'Kes 5000']
      ];
      foreach($products as $p){
        echo "
        <div class='product-card'>
          <img src='{$p['img']}' alt='{$p['name']}'/>
          <div class='card-body'>
            <h3>{$p['name']}</h3>
            <p class='price'>{$p['price']}</p>
            <button class='hero-btn'>Add to Cart</button>
          </div>
        </div>";
      }
      ?>
    </div>
  </section>

 

  <!-- TESTIMONIALS -->
  <section class="testimonials" style="padding:3rem 1rem;background:#fafafa;">
    <div class="section-header">
      <h2>What Our Customers Say</h2>
      <p>Real reviews from happy buyers.</p>
    </div>
    <div class="categories-grid">
      <div class="category-card" style="padding:1rem;">
        <p>“Amazing quality and fast delivery. I’ll definitely shop here again!”</p>
        <strong>- Sarah Kosgei.</strong>
      </div>
      <div class="category-card" style="padding:1rem;">
        <p>“The products exceeded my expectations. Great service!”</p>
        <strong>- Daniel Maina.</strong>
      </div>
      <div class="category-card" style="padding:1rem;">
        <p>“Seamless experience from browsing to checkout.”</p>
        <strong>- Priya Rahma.</strong>
      </div>
    </div>
  </section>

</body>
</html>


<?php include 'includes/footer.php'; ?>
