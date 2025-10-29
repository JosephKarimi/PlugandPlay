<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db.php';
include '../includes/helpers.php';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Manage Products</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h1>Products</h1>
  <a href="dashboard.php">Back to Dashboard</a>
  <table border="1" cellpadding="10">
    <thead>
      <tr>
        <th>ID</th><th>Name</th><th>Price</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <!-- Replace this with PHP loop fetching products -->
      <tr><td>1</td><td>USB Cable</td><td>KSh 300</td><td>Edit | Delete</td></tr>
    </tbody>
  </table>
</body>
</html>
