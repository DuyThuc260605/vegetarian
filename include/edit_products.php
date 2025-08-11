<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
require_once("../include/connect.inc.php");

$message = "";

// Lấy id sản phẩm
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    header("Location: list_products.php");
    exit();
}

// Lấy danh sách danh mục
$result_subject = mysqli_query($conn, "SELECT * FROM categories");

// Lấy thông tin sản phẩm hiện tại
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
    header("Location: list_products.php");
    exit();
}
$row = $result->fetch_assoc();
$name = $row["name"];
$price = $row["price"];
$id_subject = $row["category_id"];
$des = $row["descriptions"];
$image_old = $row["thumbnail"];
$stock = $row["stock"];

// Xử lý cập nhật
if (isset($_POST["submit"])) {

    $name_new = trim($_POST["name"]);
    $price_new = (float)$_POST["price"];
    $id_subject_new = (int)$_POST["category_id"];
    $des_new = trim($_POST["descriptions"]);
    $stock_new = (int)$_POST["stock"];

    if ($name_new === "") {
        $message = "Tên sản phẩm không được để trống.";
    } else {
        // Nếu upload ảnh mới
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            $img_name = basename($_FILES["image"]["name"]);
            $target = "../uploads/" . $img_name;
            move_uploaded_file($_FILES["image"]["tmp_name"], $target);
            // Xóa ảnh cũ
            if ($image_old && file_exists("../uploads/" . $image_old)) {
                unlink("../uploads/" . $image_old);
            }
        } else {
            $img_name = $image_old;
        }

        // Cập nhật dữ liệu
        $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, price=?, thumbnail=?, descriptions=?, stock=? WHERE id=?");
        $stmt->bind_param("isdssii", $id_subject_new, $name_new, $price_new, $img_name, $des_new, $stock_new, $id);
        $stmt->execute();

        header("Location: list_products.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f1f8e9 0%, #dcedc8 100%); min-height: 100vh; }
        .edit-card { max-width: 480px; margin: 60px auto; border-radius: 18px; box-shadow: 0 8px 32px rgba(44,62,80,0.13); }
        .form-label { font-weight: 600; color: #388e3c; }
        .form-control, .form-select { border-radius: 12px; }
        .btn-success { background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%); border: none; font-weight: 600; }
        .btn-success:hover { background: linear-gradient(90deg, #38f9d7 0%, #43e97b 100%); }
        .img-preview { border-radius: 10px; margin-bottom: 10px; border: 1px solid #e0e0e0; }
        .error { color: #d32f2f; font-weight: 500; }
    </style>
</head>
<body>
<div class="container">
    <div class="card edit-card p-4">
        <h3 class="mb-4 text-center fw-bold" style="color:#388e3c"><i class="bi bi-pencil-square me-2"></i>Sửa sản phẩm</h3>
        <?php if ($message): ?>
            <div class="alert alert-danger py-2"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Tên sản phẩm:</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Giá bán:</label>
                <input type="number" name="price" class="form-control" value="<?php echo $price; ?>" min="0" step="0.01" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Danh mục:</label>
                <select name="category_id" class="form-select" required>
                    <?php
                    mysqli_data_seek($result_subject, 0);
                    while($sub = mysqli_fetch_assoc($result_subject)) {
                        $selected = ($sub["id"] == $id_subject) ? "selected" : "";
                        echo "<option value='{$sub["id"]}' $selected>".htmlspecialchars($sub["name"])."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Ảnh hiện tại:</label><br>
                <img src="../uploads/<?php echo htmlspecialchars($image_old); ?>" width="120" class="img-preview mb-2" alt="Ảnh sản phẩm">
            </div>
            <div class="mb-3">
                <label class="form-label">Ảnh mới (nếu muốn đổi):</label>
                <input type="file" name="image" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Số lượng kho:</label>
                <input type="number" name="stock" class="form-control" value="<?php echo (int)$stock; ?>" min="0" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mô tả:</label>
                <textarea name="descriptions" rows="3" class="form-control"><?php echo htmlspecialchars($des); ?></textarea>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="list_products.php" class="btn btn-outline-secondary">Quay lại</a>
                <input type="submit" name="submit" value="Cập nhật" class="btn btn-success px-4">
            </div>
        </form>
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
