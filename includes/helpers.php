<?php
// helpers.php - Utility functions for Plug & Play Accessories

/**
 * Sanitize user input for safe output.
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Format a number as Kenyan Shilling currency.
 */
function formatCurrency($amount) {
    return 'KSh ' . number_format($amount, 2);
}

/**
 * Generate a URL-friendly slug from a string.
 */
function generateSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    return rtrim($slug, '-');
}

/**
 * Debug helper: Pretty print arrays or objects.
 */
function debug($value) {
    echo '<pre>' . print_r($value, true) . '</pre>';
}
?>
