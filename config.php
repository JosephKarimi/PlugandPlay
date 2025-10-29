<?php
// includes/config.php

// SITE SETTINGS
define('SITE_NAME', 'Plug & Play Accessories');
define('CURRENCY', 'KES');

// DATABASE SETTINGS
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Replace with your DB username
define('DB_PASS', '');          // Replace with your DB password
define('DB_NAME', 'plug_play'); // Replace with your DB name

// SAFARICOM M-PESA SETTINGS (Sandbox example)
define('MPESA_CONSUMER_KEY', 'YOUR_CONSUMER_KEY');
define('MPESA_CONSUMER_SECRET', 'YOUR_CONSUMER_SECRET');
define('MPESA_SHORTCODE', '174379');
define('MPESA_PASSKEY', 'YOUR_PASSKEY');
define('MPESA_CALLBACK', 'https://yourdomain.com/api/mpesa_callback.php');

// ERROR REPORTING (enable for development, disable for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
