<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
require_once(__DIR__ . '/connect.inc.php');

// Phân trang
$limit = 5;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// Đếm tổng số dòng
$resCount = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$rowCount = mysqli_fetch_assoc($resCount);
$totalRows = $rowCount["total"];
$totalPages = ceil($totalRows / $limit);

// Lấy dữ liệu + join tên danh mục
$sql = "SELECT products.*, categories.name AS category_name FROM products 
        LEFT JOIN categories ON products.category_id = categories.id
        LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>🥦 Product List</h2>
        <a href="insert_products.php" class="btn btn-success">➕ Add New Product</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= htmlspecialchars($row["name"]) ?></td>
                    <td><?= htmlspecialchars($row["category_name"] ?? 'Uncategorized') ?></td>
                    <td><?= number_format($row["price"],0,',','.') ?> ₫</td>
                    <td>
                        <?php if (!empty($row["thumbnail"])): ?>
                            <img src="../uploads/<?= htmlspecialchars($row["thumbnail"]) ?>" width="80" class="img-thumbnail">
                        <?php else: ?>
                            <span class="text-muted">No image</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row["descriptions"]) ?></td>
                    <td><?= (int)$row["stock"] ?></td>
                    <td>
                        <a href="edit_products.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="del_products.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- PHÂN TRANG -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>
<div class="container mt-3">
  <div class="card border-0 shadow-sm">
    <div class="card-body text-center">
      <a href="../admin/main.php" class="btn btn-outline-primary me-2 align-middle">Admin Dashboard</a>
      <a href="../include/list_products.php" class="btn btn-outline-primary me-2 align-middle">Products</a>
      <a href="../include/list_category.php" class="btn btn-outline-primary me-2 align-middle">Categories</a>
      <a href="../include/list_users.php" class="btn btn-outline-primary me-2 align-middle">Users</a>
    </div>
  </div>
</div>

</body>
</html>
