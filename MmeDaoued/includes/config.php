<?php
// Mme Daoued Patisserie - Configuration File
// Created: 2025-08-24

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mme_daoued_db');

// Site Configuration
define('SITE_NAME', 'Mme Daoued');
define('SITE_URL', 'http://localhost/MmeDaoued');
define('SITE_EMAIL', 'contact@mmedaoued.tn');
define('SITE_PHONE', '+216 71 123 456');
define('SITE_ADDRESS', '123 Avenue Habib Bourguiba, Tunis, Tunisie');

// Brand Colors
define('PRIMARY_PINK', '#D22A9B');
define('BRIGHT_GREEN', '#4CAF50');
define('BLACK_COLOR', '#000000');
define('WHITE_COLOR', '#FFFFFF');
define('SOFT_WHITE', '#FAFAFA');
define('LIGHT_BEIGE', '#F9F5F0');
define('DARK_CHOCOLATE', '#4B2E2B');
define('SOFT_GOLD', '#D4AF37');

// File Upload Settings
define('UPLOAD_PATH', 'assets/images/products/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Pagination Settings
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 10);

// Security Settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour

// Currency Settings
define('CURRENCY', 'DT');
define('CURRENCY_SYMBOL', 'DT');

// Timezone
date_default_timezone_set('Africa/Tunis');

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper function to get site URL
function getSiteUrl($path = '') {
    return SITE_URL . ($path ? '/' . ltrim($path, '/') : '');
}

// Helper function to format price
function formatPrice($price) {
    return number_format($price, 2) . ' ' . CURRENCY;
}

// Helper function to sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Helper function to check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Helper function to redirect
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Helper function to generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Helper function to verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>