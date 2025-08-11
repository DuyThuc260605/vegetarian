<?php
session_start();
require_once '../include/connect.inc.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập']);
    exit;
}

$user_id = $_SESSION['user_id'];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$new_password = $_POST['new_password'] ?? '';

$errors = [];
if ($name === '' || $email === '') {
    $errors[] = 'Tên và email không được để trống';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email không hợp lệ';
}

if ($password !== '' && $new_password !== '') {
    $stmt = $conn->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->bind_result($hashed);
    $stmt->fetch();
    $stmt->close();
    if (!password_verify($password, $hashed)) {
        $errors[] = 'Mật khẩu hiện tại không đúng';
    }
}

if ($errors) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

if ($new_password !== '') {
    $hashed_new = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('UPDATE users SET name=?, email=?, password=? WHERE id=?');
    $stmt->bind_param('sssi', $name, $email, $hashed_new, $user_id);
} else {
    $stmt = $conn->prepare('UPDATE users SET name=?, email=? WHERE id=?');
    $stmt->bind_param('ssi', $name, $email, $user_id);
}

if ($stmt->execute()) {
    // Đồng bộ lại session user_id, user name, email cho toàn site
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user'] = [
        'name' => $name,
        'email' => $email
    ];
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}
?>
