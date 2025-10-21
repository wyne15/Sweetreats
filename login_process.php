<?php
// login_process.php
// PURPOSE: Validates admin credentials using prepared statements and bcrypt (password_verify).
// On success: sets $_SESSION['admin_logged_in'] = true and redirects to admin.php.
// On failure: redirects back to admin.php with "Invalid User" or "Invalid Password".

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db_connect.php';

// Fetch posted username/password (trim to avoid accidental spaces)
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? (string)$_POST['password'] : '';

// Query for the user by username using a prepared statement
$sql = "SELECT id, username, password_hash FROM admin WHERE username = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
mysqli_close($conn);

// If user record not found → Invalid User
if (!$user) {
    header('Location: admin.php?error=' . urlencode('Invalid User'));
    exit;
}

// If password doesn't verify → Invalid Password
if (!password_verify($password, $user['password_hash'])) {
    header('Location: admin.php?error=' . urlencode('Invalid Password'));
    exit;
}

// Success: mark session and redirect to admin dashboard
$_SESSION['admin_logged_in'] = true;
header('Location: admin.php?notice=' . urlencode('Login successful.'));
exit;
?>