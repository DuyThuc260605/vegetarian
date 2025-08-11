<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: ../admin/index.php");
    exit();
}
require_once("../include/connect.inc.php");

$message = "";

// Lấy danh sách danh mục để chọn
$result_category = mysqli_query($conn, "SELECT * FROM categories");

// Xử lý thêm sản phẩm
if (isset($_POST["submit"])) {
    $name = trim($_POST["name_product"]);
    $price = (float)$_POST["price"];
    $category_id = (int)$_POST["category_id"];
    $descriptions = trim($_POST["descriptions"]);
    $stock = (int)$_POST["stock"];

    // Kiểm tra tên sản phẩm không rỗng
    if ($name === "") {
        $message = "Tên sản phẩm không được để trống.";
    } elseif (!isset($_FILES["image"]) || $_FILES["image"]["error"] != 0) {
        $message = "Vui lòng chọn ảnh.";
    } else {
        // Upload ảnh
        $img_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target = "../uploads/" . $img_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
            // Resize ảnh về kích thước 300x400px
            $resize_w = 300;
            $resize_h = 400;
            $image_type = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
            $src = null;
            if ($image_type === 'jpg' || $image_type === 'jpeg') {
                $src = imagecreatefromjpeg($target);
            } elseif ($image_type === 'png') {
                $src = imagecreatefrompng($target);
            } elseif ($image_type === 'gif') {
                $src = imagecreatefromgif($target);
            }
            if ($src) {
                $dst = imagecreatetruecolor($resize_w, $resize_h);
                // Giữ nền trong suốt cho PNG/GIF
                if ($image_type === 'png' || $image_type === 'gif') {
                    imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                }
                $src_w = imagesx($src);
                $src_h = imagesy($src);
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $resize_w, $resize_h, $src_w, $src_h);
                if ($image_type === 'jpg' || $image_type === 'jpeg') {
                    imagejpeg($dst, $target, 90);
                } elseif ($image_type === 'png') {
                    imagepng($dst, $target, 8);
                } elseif ($image_type === 'gif') {
                    imagegif($dst, $target);
                }
                imagedestroy($src);
                imagedestroy($dst);
            }
            // Thêm vào bảng products
            $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, thumbnail, descriptions, stock) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sdissi", $name, $price, $category_id, $img_name, $descriptions, $stock);
            if ($stmt->execute()) {
                header("Location: list_products.php?msg=add_success");
                exit();
            } else {
                $message = "Lỗi khi thêm sản phẩm vào cơ sở dữ liệu.";
            }
            $stmt->close();
        } else {
            $message = "Lỗi upload ảnh.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sách</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { max-width:420px; margin:50px auto; padding:24px; background:white; border-radius:14px; box-shadow:0 4px 24px rgba(44,62,80,0.10);}
        .error { color:red; }
        h2 { font-weight:700; color:#0984e3; margin-bottom:20px;}
        label { font-weight:500; }
        input, select, textarea { margin-bottom:12px; }
        .btn { min-width:100px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Thêm Sản Phẩm Mới</h2>
    <?php if ($message): ?>
        <div class="alert alert-danger py-2"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Tên sản phẩm:</label>
        <input type="text" name="name_product" class="form-control" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
        <label>Giá:</label>
        <input type="number" name="price" class="form-control" value="<?php echo isset($price) ? $price : ''; ?>" min="0" required>
        <label>Danh mục:</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Chọn loại sản phẩm --</option>
            <?php while($cat = mysqli_fetch_assoc($result_category)) { ?>
                <option value="<?php echo $cat["id"]; ?>"><?php echo htmlspecialchars($cat["name"]); ?></option>
            <?php } ?>
        </select>
        <label>Ảnh sản phẩm:</label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
        <label>Số lượng kho:</label>
        <input type="number" name="stock" class="form-control" value="<?php echo isset($stock) ? $stock : ''; ?>" min="0" required>
        <label>Mô tả:</label>
        <textarea name="descriptions" rows="3" class="form-control"><?php echo isset($descriptions) ? htmlspecialchars($descriptions) : ''; ?></textarea>
        <div class="mt-3 d-flex gap-2">
            <input type="submit" name="submit" value="Thêm" class="btn btn-success">
            <a href="list_products.php" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
</body>
</html>
