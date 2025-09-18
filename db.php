<?php
// db.php — shared DB connection + helpers
// Adjust credentials as needed.
$host = "localhost";
$user = "root"; // default in XAMPP
$pass = "";     // default in XAMPP (no password)
$dbname = "sbtech"; // ✅ your actual DB name

$conn = @new mysqli($host, $user, $pass, $dbname);
if ($conn && $conn->connect_errno) {
    // Allow the app to still function (JSON fallback on pages)
    $conn = null;
}

// --- INIT email_orders table ---
if ($conn) {
    $table_sql = "CREATE TABLE IF NOT EXISTS email_orders (
        id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        quantity INT(11) NOT NULL,
        coupon VARCHAR(50),
        price_per_email DECIMAL(10,2) NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    if (!$conn->query($table_sql)) {
        die("Table creation failed: " . $conn->error);
    }
}

// --- Sessions ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Helpers ---
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php?next=" . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function active($path) {
    return basename($_SERVER['PHP_SELF']) === $path ? 'active' : '';
}

function json_store($path, $record) {
    $dir = dirname($path);
    if (!is_dir($dir)) @mkdir($dir, 0777, true);
    $arr = file_exists($path) ? json_decode(@file_get_contents($path), true) : [];
    if (!is_array($arr)) $arr = [];
    $arr[] = $record;
    @file_put_contents($path, json_encode($arr, JSON_PRETTY_PRINT));
}
?>
