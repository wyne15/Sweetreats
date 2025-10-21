<?php
// daily_menu.php
// PURPOSE: Public page that shows only today's menu items (date_added = today).
// If there are no items for today, a friendly message is shown.
// Each item displays: name, description, and price in £.

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db_connect.php';

// Build and run a prepared statement to select today's items
$sql = "SELECT item_name, description, price FROM menu WHERE date_added = CURDATE() ORDER BY id DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Collect items into an array
$items = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sweetreats • Daily Menu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
// Render the shared navigation
$logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<div class="navbar">
  <div class="nav-left">
    <a href="home.php">Home</a>
    <a href="daily_menu.php">Daily Menu</a>
  </div>
  <div class="nav-right">
    <?php if ($logged_in): ?>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="admin.php">Admin</a>
    <?php endif; ?>
  </div>
</div>

<div class="container">
  <div class="card">
    <h1>Today's Menu</h1>
    <p class="muted">Only items added for today are shown. Prices are in GBP (£).</p>
  </div>

  <?php if (empty($items)): ?>
    <div class="card">
      <h2 class="center">No items yet for today</h2>
      <p class="center">Please check back later — our bakers may be mixing up something delicious right now!</p>
    </div>
  <?php else: ?>
    <?php foreach ($items as $item): ?>
      <div class="card">
        <h3><?php echo h($item['item_name']); ?></h3>
        <p><?php echo nl2br(h($item['description'])); ?></p>
        <p class="right"><strong>£<?php echo number_format((float)$item['price'], 2); ?></strong></p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
</body>
</html>
