<?php
require_once("../include/connect.inc.php");

// Lấy số lượng sách
$resBook = $conn->query("SELECT COUNT(*) AS total FROM tblbooks");
$total_books = $resBook ? $resBook->fetch_assoc()['total'] : 0;

// Lấy số lượng thể loại
$resCategory = $conn->query("SELECT COUNT(*) AS total FROM tblsubject");
$total_categories = $resCategory ? $resCategory->fetch_assoc()['total'] : 0;

// Lấy số lượng người dùng
$resUser = $conn->query("SELECT COUNT(*) AS total FROM tbluser");
$total_users = $resUser ? $resUser->fetch_assoc()['total'] : 0;
?>
<div class="card border-0 shadow-sm">
  <div class="card-body">
    <h5 class="card-title">Bảng điều khiển</h5>
    <p class="card-text">Chào mừng đến với hệ thống quản trị Bookshop.</p>
    <ul>
      <li>✔️ Tổng số sách: <?php echo $total_books; ?></li>
      <li>✔️ Tổng số thể loại: <?php echo $total_categories; ?></li>
      <li>✔️ Tổng số người dùng: <?php echo $total_users; ?></li>
    </ul>
  </div>
</div>
