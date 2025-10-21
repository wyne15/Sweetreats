<?php
// admin.php
// PURPOSE: Single entry for the admin area.
// - If not logged in: show a login form.
// - If logged in: show a form to add menu items (name, description, price, date).
// Login messages:
//   - Invalid username → "Invalid User"
//   - Invalid password → "Invalid Password"

require_once __DIR__ . '/config.php';

$logged_in = is_logged_in();
$error = isset($_GET['error']) ? $_GET['error'] : '';
$notice = isset($_GET['notice']) ? $_GET['notice'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sweetreats • Admin</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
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
  <?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid #d62828;">
      <strong><?php echo h($error); ?></strong>
    </div>
  <?php endif; ?>

  <?php if (!empty($notice)): ?>
    <div class="card" style="border-left:4px solid #2a9d8f;">
      <strong><?php echo h($notice); ?></strong>
    </div>
  <?php endif; ?>

  <?php if (!$logged_in): ?>
    <!-- Login form (shown when not logged in) -->
    <div class="card">
      <h1>Admin Login</h1>
      <form method="post" action="login_process.php">
        <!-- Username field -->
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <!-- Password field -->
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <p class="small">Use the provided classroom credentials. Passwords are checked using bcrypt via password_verify().</p>
        <p><button class="btn" type="submit">Login</button></p>
      </form>
    </div>
  <?php else: ?>
    <!-- Admin dashboard (shown when logged in) -->
    <div class="card">
      <h1>Add a Menu Item</h1>
      <p class="muted">Enter a menu item for a specific date. Dates are entered as <strong>DD/MM/YYYY</strong>, but stored as <strong>YYYY-MM-DD</strong>.</p>
      <form method="post" action="menu_add.php">
        <label for="item_name">Item Name</label>
        <input type="text" id="item_name" name="item_name" maxlength="120" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" maxlength="500" rows="4" required></textarea>

        <div class="form-row">
          <div>
            <label for="price">Price (£)</label>
            <input type="number" id="price" name="price" min="0" step="0.01" required>
          </div>
          <div>
            <label for="date_added">Date (DD/MM/YYYY)</label>
            <input type="text" id="date_added" name="date_added" placeholder="e.g. 21/10/2025" required>
          </div>
        </div>

        <p><button class="btn" type="submit">Add Item</button></p>
      </form>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
