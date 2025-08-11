<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
require_once("../include/connect.inc.php");

// Lấy id từ URL
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    header("Location: list_category.php");
    exit();
}


// Xóa tất cả sản phẩm thuộc danh mục này
$stmt = $conn->prepare("DELETE FROM products WHERE category_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Xóa danh mục
$stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Quay về danh sách
header("Location: list_category.php");
exit();
?>
