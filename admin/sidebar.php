<?php
require_once("../include/connect.inc.php");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
</head>
<body>
  <?php include('sidebar.php'); ?>

  <div class="content" style="margin-left: 220px; padding: 20px;">
    <?php
    $page = $_GET['page'] ?? 'dashboard';

    $allowed_pages = ['dashboard', 'books', 'categories', 'users'];

    if (in_array($page, $allowed_pages)) {
        $file = "include/list_{$page}.php";
        if (file_exists($file)) {
            include($file);
        } else {
            echo "<p>🔍 Trang $page chưa được tạo.</p>";
        }
    } else {
        echo "<p>⚠️ Trang không hợp lệ.</p>";
    }
    ?>
  </div>
</body>
</html>
<div style="width: 200px; height: 100vh; background-color: #f0f0f0; position: fixed; top: 0; left: 0; padding: 20px;">
  <h2 style="font-size: 20px; margin-bottom: 30px;">📚 Admin</h2>

  <ul style="list-style: none; padding: 0;">
    <li style="margin-bottom: 15px;">
      <a href="index.php?page=dashboard" style="text-decoration: none;">🏠 Dashboard</a>
    </li>
    <li style="margin-bottom: 15px;">
      <a href="index.php?page=books" style="text-decoration: none;">📖 Quản lý sách</a>
    </li>
    <li style="margin-bottom: 15px;">
      <a href="index.php?page=categories" style="text-decoration: none;">📂 Quản lý thể loại</a>
    </li>
    <li style="margin-bottom: 15px;">
      <a href="index.php?page=users" style="text-decoration: none;">👤 Quản lý người dùng</a>
    </li>
  </ul>
</div>
<?php
<a class="nav-link" href="main.php">Dashboard</a>
<a class="nav-link" href="../include/list_books.php">Sách</a>
<a class="nav-link" href="../include/list_users.php">Người dùng</a>
?>
