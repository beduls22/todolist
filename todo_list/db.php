<?php
// Database configuration
if (!defined('DB_INITIALIZED')) {
    define('DB_SERVER', 'localhost');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', '');
    define('DB_NAME', 'todo_list');
    define('DB_INITIALIZED', true);
}

// Create connection
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Mulai sesi di sini agar tersedia di semua file yang meng-include db.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
