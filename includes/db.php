<?php
// db.php - Database connection for Plug & Play Accessories

$host = "localhost";       // Database host
$user = "root";            // Your MySQL username
$pass = "";                // Your MySQL password (set this if not empty)
$dbname = "plug_play_db";  // Database name

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set character set for UTF-8 support
mysqli_set_charset($conn, "utf8");
?>
