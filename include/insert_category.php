<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
require_once(__DIR__ . "/connect.inc.php");


$message = "";

// Xử lý khi bấm nút Thêm
if (isset($_POST["submit"])) {
    $name = trim($_POST["name_subject"]);
    if ($name === "") {
        $message = "Tên danh mục không được để trống.";
    } else {
        // Thêm vào bảng categories
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->close();
        header("Location: list_subjects.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Danh mục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Thêm Danh mục mới</h5>
        </div>
        <div class="card-body">
            <?php if ($message): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Tên danh mục:</label>
                    <input type="text" name="name_subject" class="form-control"
                           value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                </div>
                <button type="submit" name="submit" class="btn btn-success">Thêm</button>
                <a href="list_subjects.php" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
