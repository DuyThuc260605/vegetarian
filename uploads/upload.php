<?php
// filepath: c:\Xampp\htdocs\WEBBOOK\uploads\upload.php

// Đảm bảo chỉ xử lý khi có file gửi lên qua POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $uploadDir = __DIR__ . '/'; // Thư mục hiện tại (uploads)
    $file = $_FILES['image'];

    // Kiểm tra lỗi upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Lỗi upload file.']);
        exit;
    }

    // Kiểm tra định dạng file ảnh
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Chỉ cho phép upload ảnh JPG, PNG, GIF, WEBP.']);
        exit;
    }

    // Đặt tên file mới để tránh trùng
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = time() . '_' . uniqid() . '.' . $ext;
    $target = $uploadDir . $newName;

    // Di chuyển file vào thư mục uploads
    if (move_uploaded_file($file['tmp_name'], $target)) {
        echo json_encode(['success' => true, 'filename' => $newName, 'message' => 'Upload thành công!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Không thể lưu file.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Không có file upload.']);
}
?>