<?php
// ============================================================
// includes/config.php
// Database connection & global configuration
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Default XAMPP MySQL user
define('DB_PASS', '');            // Default XAMPP MySQL password (empty)
define('DB_NAME', 'pashubazar');

define('SITE_NAME', 'PashuBazar');
define('SITE_URL', 'http://localhost/pashubazar');
define('UPLOAD_DIR', __DIR__ . '/../assets/images/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/images/uploads/');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// -----------------------------------------------
// Create MySQLi connection
// -----------------------------------------------
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:30px;background:#fff0f0;border:1px solid red;margin:20px;">
        <h3>Database Connection Failed</h3>
        <p>' . $conn->connect_error . '</p>
        <p>Please make sure MySQL is running in XAMPP and the database <strong>pashubazar</strong> exists.</p>
    </div>');
}

$conn->set_charset('utf8mb4');

// -----------------------------------------------
// Helper Functions
// -----------------------------------------------

/**
 * Sanitize user input to prevent XSS
 */
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Check if user is logged in; redirect if not
 */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        redirect(SITE_URL . '/pages/login.php');
    }
}

/**
 * Check if user has a specific role
 */
function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        redirect(SITE_URL . '/index.php?error=unauthorized');
    }
}

/**
 * Format price in BDT
 */
function formatPrice($amount) {
    return '৳ ' . number_format($amount, 0, '.', ',');
}

/**
 * Get status badge HTML
 */
function statusBadge($status) {
    $badges = [
        'pending'   => 'warning',
        'approved'  => 'success',
        'sold'      => 'secondary',
        'rejected'  => 'danger',
        'accepted'  => 'success',
        'completed' => 'info',
    ];
    $color = $badges[$status] ?? 'secondary';
    return '<span class="badge bg-' . $color . '">' . ucfirst($status) . '</span>';
}

/**
 * Get livestock image URL, fallback to placeholder
 */
function getImageUrl($image) {
    // If image field is empty or is the default placeholder
    if (empty($image) || $image === 'default.jpg') {
        return SITE_URL . '/assets/images/placeholder.png';
    }
    // Check if the uploaded file actually exists on disk
    $fullPath = UPLOAD_DIR . $image;
    if (file_exists($fullPath)) {
        return UPLOAD_URL . $image;
    }
    // File doesn't exist — fall back to placeholder
    return SITE_URL . '/assets/images/placeholder.png';
}

/**
 * Convert age in months to readable string
 */
function formatAge($months) {
    if ($months < 12) return $months . ' months';
    $y = floor($months / 12);
    $m = $months % 12;
    return $y . ' yr' . ($y > 1 ? 's' : '') . ($m ? ' ' . $m . ' mo' : '');
}
?>
