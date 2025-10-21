<?php
// config.php
// PURPOSE: Global configuration. Starts session, defines DB constants, and small helper functions.
// This file is included by every PHP script that needs sessions or database access.

// --- Start session on every request (required for login state) ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Database connection constants (match your MySQL setup) ---
define('DB_HOST', 'localhost');   // MySQL host
define('DB_USER', 'admin');       // MySQL user
define('DB_PASS', 'admin');       // MySQL password
define('DB_NAME', 'bakerydb');    // Database name

// --- Output escaping helper: always escape before printing to HTML ---
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// --- Logged-in helper ---
function is_logged_in() {
    return !empty($_SESSION['admin_logged_in']);
}

// --- Date helpers ---
// Convert a date from DD/MM/YYYY (user input/display) to YYYY-MM-DD (database storage)
function to_db_date($dmy) {
    $dmy = trim((string)$dmy);
    $dt = DateTime::createFromFormat('d/m/Y', $dmy);
    if (!$dt) { return false; }
    return $dt->format('Y-m-d');
}

// Convert a date from YYYY-MM-DD (database) to DD/MM/YYYY (for display)
function from_db_date($ymd) {
    $ymd = trim((string)$ymd);
    $dt = DateTime::createFromFormat('Y-m-d', $ymd);
    if (!$dt) { return ''; }
    return $dt->format('d/m/Y');
}
?>