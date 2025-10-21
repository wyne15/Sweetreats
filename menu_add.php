<?php
// menu_add.php
// PURPOSE: Processes POSTed form data to insert a new menu item using a prepared statement.
// - Requires admin to be logged in (checks $_SESSION['admin_logged_in']).
// - Converts date from DD/MM/YYYY to YYYY-MM-DD before inserting.
// - Redirects back to admin.php with a status notice.

require_once __DIR__ . '/config.php';

if (!is_logged_in()) {
    header('Location: admin.php?error=' . urlencode('Please log in.'));
    exit;
}

require_once __DIR__ . '/db_connect.php';

// Collect and sanitize inputs
$item_name   = isset($_POST['item_name']) ? trim($_POST['item_name']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$price       = isset($_POST['price']) ? (float)$_POST['price'] : 0.00;
$date_text   = isset($_POST['date_added']) ? trim($_POST['date_added']) : '';

// Convert date to DB format
$db_date = to_db_date($date_text);
if ($db_date === false) {
    mysqli_close($conn);
    header('Location: admin.php?error=' . urlencode('Invalid date format. Use DD/MM/YYYY.'));
    exit;
}

// Insert using a prepared statement
$sql = "INSERT INTO menu (item_name, description, price, date_added) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ssds', $item_name, $description, $price, $db_date);
$ok = mysqli_stmt_execute($stmt);
$err = $ok ? '' : mysqli_error($conn);

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Redirect with a notice message
if ($ok) {
    header('Location: admin.php?notice=' . urlencode('Item added for ' . from_db_date($db_date) . '.'));
} else {
    header('Location: admin.php?error=' . urlencode('Insert failed: ' . $err));
}
exit;
?>