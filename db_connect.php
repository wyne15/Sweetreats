<?php
// db_connect.php
// PURPOSE: Opens a procedural mysqli connection using constants from config.php.
// Include this file whenever you need $conn to run queries.

require_once __DIR__ . '/config.php';

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// If connection fails, stop with an error message (classroom-style handling)
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Ensure UTF-8 for international characters
mysqli_set_charset($conn, 'utf8mb4');
?>