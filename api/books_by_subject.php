<?php
require_once __DIR__ . '/../include/connect.inc.php';
header('Content-Type: application/json');
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$where = '';
if ($category_id > 0) {
    $where = 'WHERE products.category_id = ' . $category_id;
}
$sql = "SELECT products.*, categories.name AS category_name FROM products LEFT JOIN categories ON products.category_id = categories.id $where ORDER BY products.id DESC";
$result = $conn->query($sql);
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = [
        'id' => (int)$row['id'],
        'name' => $row['name'],
        'price' => (float)$row['price'],
        'thumbnail' => $row['thumbnail'],
        'descriptions' => $row['descriptions'],
        'category_name' => $row['category_name'],
        'stock' => (int)$row['stock']
    ];
}
echo json_encode(['products' => $products]);
