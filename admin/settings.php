<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Example: Save settings (expand for real use)
    $store_name = sanitize($_POST['store_name']);
    $currency = sanitize($_POST['currency']);
    $message = "Settings saved (not yet stored in DB).";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Settings</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h1>Settings</h1>
  <a href="dashboard.php">Back to Dashboard</a>
  <?php if (!empty($message)) echo "<p>$message</p>"; ?>
  <form method="POST" action="settings.php">
    <label>Store Name:</label>
    <input type="text" name="store_name" value="Plug & Play Accessories">
    <label>Currency:</label>
    <input type="text" name="currency" value="KSh">
    <button type="submit">Save</button>
  </form>
</body>
</html>
