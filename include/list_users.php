<?php
require_once("../include/connect.inc.php");
$result = $conn->query("SELECT id, name, role FROM users");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Danh sách người dùng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-primary text-white rounded-top">
      <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Danh sách người dùng</h5>
    </div>
    <div class="card-body">
      <p class="text-muted mb-3">Dưới đây là danh sách các người dùng trong hệ thống.</p>
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle rounded">
          <thead class="table-primary">
            <tr>
              <th style="width:60px;" class="text-center">ID</th>
              <th>Tên đăng nhập</th>
              <th class="text-center">Quyền</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td class="text-center fw-bold"><?php echo $row['id']; ?></td>
                  <td><?php echo htmlspecialchars($row['name']); ?></td>
                  <td class="text-center">
                    <span class="badge px-3 py-2 <?php echo $row['role'] == 'admin' ? 'bg-danger' : 'bg-secondary'; ?>"><?php echo $row['role'] == 'admin' ? 'Quản trị' : 'Người dùng'; ?></span>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="3" class="text-center text-muted py-4">Không có dữ liệu</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div class="container mt-3">
  <div class="card border-0 shadow-sm">
    <div class="card-body text-center">
      <a href="../admin/main.php" class="btn btn-outline-primary me-2 align-middle">Trang quản trị</a>
      <a href="../include/list_products.php" class="btn btn-outline-primary me-2 align-middle">Sản phẩm</a>
      <a href="../include/list_category.php" class="btn btn-outline-primary me-2 align-middle">Danh mục</a>
      <a href="../include/list_users.php" class="btn btn-outline-primary me-2 align-middle">Người dùng</a>
    </div>
  </div>
</div>

</body>
</html>
