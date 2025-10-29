<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h1>Admin Dashboard</h1>
  <nav>
    <a href="products.php">Manage Products</a> |
    <a href="orders.php">View Orders</a> |
    <a href="settings.php">Settings</a> |
    <a href="logout.php">Logout</a>
  </nav>
  <section>
    <h2>Quick Stats</h2>
    <p>Total Orders: (fetch from DB)</p>
    <p>Total Products: (fetch from DB)</p>
  </section>
</body>
</html>
