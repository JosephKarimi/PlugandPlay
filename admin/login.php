<?php
session_start();
include '../includes/helpers.php';
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = sanitize($_POST['password']);

    // Simple demo login (replace with DB validation + hashing)
    if ($username === 'admin' && $password === 'password') {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    /* Additional admin login styles */
    body {
      background: linear-gradient(135deg, #ff4f81 0%, #1a1a1a 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-card {
      background: #fff;
      padding: 2rem 2.5rem;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }
    .login-card h2 {
      color: #ff4f81;
      margin-bottom: 1.5rem;
    }
    .login-card .error {
      color: red;
      font-size: 0.9rem;
      margin-bottom: 1rem;
    }
    .login-card label {
      display: block;
      text-align: left;
      margin-bottom: 0.3rem;
      font-weight: bold;
      color: #333;
    }
    .login-card input {
      width: 100%;
      padding: 10px;
      margin-bottom: 1rem;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 0.95rem;
    }
    .login-card input:focus {
      border-color: #ff4f81;
      outline: none;
      box-shadow: 0 0 6px rgba(255,79,129,0.3);
    }
    .login-card button {
      width: 100%;
      background-color: #ff4f81;
      color: #fff;
      border: none;
      padding: 10px;
      font-size: 1rem;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .login-card button:hover {
      background-color: #d93a68;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h2>Admin Login</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="login.php">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" placeholder="Enter username" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" placeholder="Enter password" required>

      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
