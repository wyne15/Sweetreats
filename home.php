<?php
// home.php
// PURPOSE: Public landing page that introduces the bakery and shows top navigation.
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sweetreats • Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
// Small inline nav builder (duplicated for simplicity; no includes to keep single-file structure)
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
    <h1>Welcome to Sweetreats Bakery</h1>
    <p>Freshly baked goods made with simple ingredients and a lot of love. Every morning we prepare a <strong>Daily Menu</strong> with items ready for today only.</p>
    <p class="muted">Use the buttons above to browse the site. The Daily Menu shows only items added for today.</p>
  </div>
  <div class="card">
    <h2>Quick Links</h2>
    <p>
      <a class="btn" href="daily_menu.php">See Today's Menu</a>
      <a class="btn" href="admin.php">Admin Login</a>
    </p>
    <p class="small">Note: Admin area is for staff to log in and add today's items.</p>
  </div>
</div>
</body>
</html>
