<?php
// templates/product-card.php
// Expects: $product = ['id'=>1,'name'=>'Wireless Mouse','price'=>1500,'image'=>'images/mouse.jpg']
?>
<div class="product-card">
  <a href="product.php?id=<?php echo htmlspecialchars($product['id']); ?>">
    <div class="product-image">
      <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
    <div class="product-info">
      <h4 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h4>
      <p class="product-price">KES <?php echo number_format($product['price']); ?></p>
      <form method="POST" action="add_to_cart.php">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <button type="submit" class="add-to-cart-btn">Add to Cart</button>
      </form>
    </div>
  </a>
</div>

<style>
.product-card {
  border: 1px solid #eee;
  border-radius: 12px;
  overflow: hidden;
  width: 220px;
  margin: 10px;
  display: inline-block;
  vertical-align: top;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  text-align: center;
}
.product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.product-card img {
  width: 100%;
  height: 150px;
  object-fit: cover;
}
.product-info {
  padding: 10px;
}
.product-name {
  font-size: 1rem;
  color: #333;
  margin: 5px 0;
}
.product-price {
  font-size: 0.9rem;
  color: #ff4081; /* matches your pink accent */
  margin: 5px 0;
}
.add-to-cart-btn {
  padding: 6px 12px;
  background: #000;
  color: #fff;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.3s ease;
}
.add-to-cart-btn:hover {
  background: #ff4081;
}
</style>
