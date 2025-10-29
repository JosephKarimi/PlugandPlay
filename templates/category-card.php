<?php
// templates/category-card.php
// Expects: $category = ['id'=>1, 'name'=>'Laptops', 'image'=>'images/laptops.jpg']
?>
<div class="category-card">
  <a href="category.php?id=<?php echo htmlspecialchars($category['id']); ?>">
    <div class="category-image">
      <img src="<?php echo htmlspecialchars($category['image']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>">
    </div>
    <h3 class="category-title"><?php echo htmlspecialchars($category['name']); ?></h3>
  </a>
</div>

<style>
.category-card {
  display: inline-block;
  text-align: center;
  border: 1px solid #eee;
  border-radius: 12px;
  overflow: hidden;
  width: 180px;
  margin: 10px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.category-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.category-card img {
  width: 100%;
  height: 120px;
  object-fit: cover;
}
.category-title {
  padding: 10px;
  font-size: 1rem;
  color: #333;
}
</style>
