<?php
session_start();
require_once '../include/connect.inc.php';

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, username, name, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $db_username, $name, $hashed_password);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $db_username;
            $_SESSION['fullname'] = $name;
            echo json_encode(['success' => true, 'message' => 'Đăng nhập thành công']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Mật khẩu không đúng']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Tài khoản không tồn tại']);
    }
}
?>
