<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
require_once("../include/connect.inc.php");

$message = "";

// Lấy ID danh mục từ URL
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    header("Location: list_category.php");
    exit();
}

// Lấy thông tin danh mục hiện tại
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
    header("Location: list_category.php");
    exit();
}
$row = $result->fetch_assoc();
$name = $row["name"];

// Xử lý cập nhật
if (isset($_POST["submit"])) {
    $name_new = trim($_POST["name_subject"]);
    if ($name_new === "") {
        $message = "Tên danh mục không được để trống.";
    } else {
        $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name_new, $id);
        $stmt->execute();
    header("Location: list_category.php");
    exit();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Chủ đề</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Sửa Chủ đề</h5>
        </div>
        <div class="card-body">
            <?php if ($message): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Tên danh mục:</label>
                    <input type="text" name="name_subject" class="form-control" 
                           value="<?php echo htmlspecialchars($name); ?>">
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Cập nhật</button>
                <a href="list_category.php" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
