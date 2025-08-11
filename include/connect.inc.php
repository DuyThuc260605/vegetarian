<?php
$servername = 'localhost';
$username   = 'root';
$password   = '';          // mật khẩu MySQL của bạn (XAMPP mặc định để trống)
$dbname     = 'ecommerce';

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die('Kết nối thất bại: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
