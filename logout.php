<?php
// logout.php
// PURPOSE: Destroys the current session and redirects to the admin login page.

require_once __DIR__ . '/config.php';

// Clear session array
$_SESSION = [];

// Destroy the session cookie (if exists)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Finally destroy session and redirect
session_destroy();
header('Location: admin.php?notice=' . urlencode('Logged out.'));
exit;
?>