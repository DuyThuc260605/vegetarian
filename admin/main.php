<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require_once("../include/connect.inc.php");

// Lấy số lượng sản phẩm
$resBook = $conn->query("SELECT COUNT(*) AS total FROM products");
$total_books = $resBook ? $resBook->fetch_assoc()['total'] : 0;

// Lấy số lượng danh mục
$resSubject = $conn->query("SELECT COUNT(*) AS total FROM categories");
$total_subjects = $resSubject ? $resSubject->fetch_assoc()['total'] : 0;

// Lấy số lượng người dùng
$resUser = $conn->query("SELECT COUNT(*) AS total FROM users");
$total_users = $resUser ? $resUser->fetch_assoc()['total'] : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f8fafc;
      font-family: 'Montserrat', Arial, sans-serif;
      min-height: 100vh;
    }
    .admin-header {
      background: #fff;
      box-shadow: 0 2px 12px rgba(44,62,80,0.07);
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .admin-header .brand {
      font-weight: 700;
      font-size: 1.5rem;
      color: #6366f1;
      letter-spacing: 2px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .admin-header .user-info {
      font-size: 1rem;
      color: #636e72;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .admin-header .logout-btn {
      border-radius: 8px;
      font-weight: 500;
      padding: 7px 20px;
      font-size: 1rem;
      background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%);
      border: none;
      color: #fff;
      transition: background 0.2s;
      margin-left: 10px;
    }
    .admin-header .logout-btn:hover {
      background: linear-gradient(90deg, #60a5fa 0%, #6366f1 100%);
      color: #fff;
    }
    .sidebar {
      background: linear-gradient(135deg, #6366f1 0%, #60a5fa 100%);
      color: #fff;
      min-height: 100vh;
      width: 220px;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 99;
      box-shadow: 2px 0 12px rgba(44,62,80,0.08);
      padding-top: 80px;
    }
    .sidebar .nav-link {
      color: #fff;
      font-weight: 500;
      padding: 14px 24px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      transition: background 0.2s;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.08rem;
      border-radius: 0 30px 30px 0;
      margin-bottom: 2px;
    }
    .sidebar .nav-link.active, .sidebar .nav-link:hover {
      background: rgba(255,255,255,0.18);
      color: #222 !important;
    }
    .sidebar .nav-link i {
      font-size: 1.2rem;
    }
    .content-area {
      margin-left: 220px;
      padding: 40px 32px;
      min-height: 100vh;
      background: #f8fafc;
    }
    .dashboard-cards .card {
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(44,62,80,0.10);
      transition: transform 0.2s;
      background: #fff;
      border: none;
    }
    .dashboard-cards .card:hover {
      transform: translateY(-4px) scale(1.03);
      box-shadow: 0 8px 32px rgba(44,62,80,0.13);
    }
    .dashboard-cards .card-body {
      display: flex;
      align-items: center;
      gap: 18px;
    }
    .dashboard-cards .icon-box {
      width: 56px;
      height: 56px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 14px;
      background: #e0e7ff;
      font-size: 2rem;
    }
    .dashboard-cards .card-title {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 2px;
      color: #6366f1;
    }
    .dashboard-cards .card-value {
      font-size: 2.1rem;
      font-weight: 700;
      color: #6366f1;
    }
    .recent-activity {
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(44,62,80,0.10);
      margin-top: 2.5rem;
      background: #fff;
      padding: 2rem;
    }
    .recent-activity .card-header {
      background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%);
      color: #fff;
      font-weight: 600;
      border-radius: 18px 18px 0 0 !important;
      font-size: 1.15rem;
      border: none;
    }
    .recent-activity .card-body {
      font-size: 1.05rem;
      color: #636e72;
    }
    @media (max-width: 991.98px) {
      .sidebar {
        position: static;
        width: 100%;
        min-height: auto;
        box-shadow: none;
        padding-top: 0;
      }
      .content-area {
        margin-left: 0;
        padding: 1.2rem 0.5rem;
      }
      .dashboard-cards .card-body {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }
    }
  </style>
</head>
<body>
  <header class="admin-header">
    <div class="brand">
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Logo" style="width:36px;">
      Products Admin
    </div>
    <div class="user-info">
      <i class="bi bi-person-circle"></i> <?php echo htmlentities($_SESSION['username']); ?>
      <a href="logout.php" class="logout-btn">Đăng xuất</a>
    </div>
  </header>
  <nav class="sidebar">
    <ul class="nav flex-column mb-auto">
      <li><a class="nav-link active" href="main.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
      <li><a class="nav-link" href="../include/list_products.php"><i class="bi bi-book"></i> Sản Phẩm</a></li>
      <li><a class="nav-link" href="../include/list_category.php"><i class="bi bi-tags"></i> Danh Mục</a></li>
      <li><a class="nav-link" href="../include/list_users.php"><i class="bi bi-people"></i> Người dùng</a></li>
      <li><a class="nav-link" href="#"><i class="bi bi-gear"></i> Cài đặt</a></li>
    </ul>
  </nav>
  <main class="content-area">
    <h1 class="fw-bold mb-4" style="color:#6366f1;">Bảng điều khiển quản trị</h1>
    <p class="lead mb-4">Chào mừng bạn đến khu vực quản trị Sản Phẩm. Hãy chọn chức năng ở menu trái để quản lý dữ liệu!</p>
    <div class="row dashboard-cards g-4 mb-4">
      <div class="col-md-6 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="icon-box text-primary"><i class="bi bi-book"></i></div>
            <div>
              <div class="card-title">Số lượng sản phẩm</div>
              <div class="card-value"><?php echo $total_books; ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="icon-box text-success"><i class="bi bi-tags"></i></div>
            <div>
              <div class="card-title">Danh Mục</div>
              <div class="card-value"><?php echo $total_subjects; ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="icon-box text-danger"><i class="bi bi-people"></i></div>
            <div>
              <div class="card-title">Người dùng</div>
              <div class="card-value"><?php echo $total_users; ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="recent-activity card border-0 shadow-sm">
      <div class="card-header">Hoạt động gần đây</div>
      <div class="card-body">
        <p class="mb-0">Bạn vừa đăng nhập vào hệ thống. Các hoạt động quản trị sẽ hiển thị tại đây.</p>
      </div>
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    sidebarToggle?.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });
  </script>
</body>
</html>

