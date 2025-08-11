<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
require_once("../include/connect.inc.php");

// Lấy id sản phẩm
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    header("Location: list_products.php");
    exit();
}

// Lấy tên file ảnh để xóa
$stmt = $conn->prepare("SELECT thumbnail FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $image = $row["thumbnail"];
    $stmt->close();
    // Xóa file ảnh nếu tồn tại
    if ($image && file_exists("../uploads/" . $image)) {
        unlink("../uploads/" . $image);
    }
    // Xóa sản phẩm trong CSDL
    $stmt2 = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();
}
// Quay lại danh sách
header("Location: list_products.php");
exit();
?>
