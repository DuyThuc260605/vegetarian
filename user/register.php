<?php
session_start();
require_once '../include/connect.inc.php';

if ($_POST) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    // Kiểm tra username đã tồn tại
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username or email already exists']);
        exit;
    }
    
    // Thêm user mới
    $stmt = $conn->prepare("INSERT INTO users (username, name, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'user')");
    $stmt->bind_param("sssss", $username, $name, $email, $phone, $password);
    
    if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Registration successful']);
    } else {
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
    }
}
?>