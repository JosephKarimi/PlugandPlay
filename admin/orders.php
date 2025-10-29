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
  <title>Orders</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h1>Orders</h1>
  <a href="dashboard.php">Back to Dashboard</a>
  <table border="1" cellpadding="10">
    <thead>
      <tr>
        <th>Order ID</th><th>Customer</th><th>Total</th><th>Date</th><th>Status</th>
      </tr>
    </thead>
    <tbody>
      <!-- Replace with DB loop -->
      <tr><td>1001</td><td>John Doe</td><td>KSh 2,500</td><td>2025-09-22</td><td>Pending</td></tr>
    </tbody>
  </table>
</body>
</html>
