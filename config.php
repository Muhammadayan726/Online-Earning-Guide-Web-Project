<?php
// ============================================
// Database Configuration File
// Update these settings to match your XAMPP setup
// ============================================

define('DB_HOST', 'localhost');     // XAMPP MySQL host
define('DB_USER', 'root');          // XAMPP default user
define('DB_PASS', '');              // XAMPP default password (empty)
define('DB_NAME', 'online_earning_guide');

define('SITE_NAME', 'Online Earning Guide');
define('SITE_URL', 'http://localhost/online-earning-guide');

// Connect to database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("<div style='font-family:sans-serif;padding:20px;background:#f8d7da;color:#721c24;border-radius:8px;margin:20px;'>
        <h3>Database Connection Failed</h3>
        <p>Error: " . mysqli_connect_error() . "</p>
        <p>Please make sure:</p>
        <ul>
            <li>XAMPP Apache and MySQL are running</li>
            <li>You imported <strong>database.sql</strong> in phpMyAdmin</li>
            <li>Database name is <strong>online_earning_guide</strong></li>
        </ul>
    </div>");
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper: get current user
function getCurrentUser($conn) {
    if (!isLoggedIn()) return null;
    $id = (int)$_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    return mysqli_fetch_assoc($result);
}

// Helper: sanitize input
function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

// Helper: redirect
function redirect($url) {
    header("Location: $url");
    exit();
}
?>
