<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'portfolio_db');

// Site Configuration
define('SITE_NAME', 'Portfolio Admin');
define('SITE_URL', 'http://localhost/PortfolioWebsite');

// Admin Credentials (Change in production!)
define('ADMIN_USERNAME', 'kong1322');
define('ADMIN_PASSWORD', '132547');


// Session Configuration
session_start();

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}
?>
