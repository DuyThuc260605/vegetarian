<?php
session_start();
require_once("connect.inc.php");

// Xử lý xóa danh mục nếu có yêu cầu
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $del_id = (int)$_GET['del'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    $stmt->close();
    header("Location: list_subjects.php");
    exit();
}

// Lấy danh sách danh mục
$result = $conn->query("SELECT id, name FROM categories");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách chủ đề</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white rounded-top">
            <h5 class="mb-0"><i class="bi bi-tags me-2"></i>Danh sách thể loại</h5>
        </div>
        <div class="card-body">
            <a href="insert_category.php" class="btn btn-success mb-3">+ Thêm thể loại mới</a>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle rounded">
                    <thead class="table-primary">
                        <tr>
                            <th style="width:60px;" class="text-center">ID</th>
                            <th>Tên thể loại</th>
                            <th style="width:120px;" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-center fw-bold"><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td class="text-center">
                                        <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                        <a href="list_category.php?del=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa danh mục này?');">Xóa</a>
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
