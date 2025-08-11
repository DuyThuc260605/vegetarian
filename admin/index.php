<?php
require_once '../include/connect.inc.php';

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');

  // Xử lý ghi nhớ đăng nhập
  $remember = isset($_POST['remember']);

  if ($username === '' || $password === '') {
    $error = 'Vui lòng nhập đầy đủ thông tin.';
  } else {
    $password_md5 = md5($password);
    $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password_md5);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {
      session_start();
      $_SESSION['admin'] = $username;
      // Khi đăng nhập thành công
      $_SESSION['username'] = $username;
      // Nếu chọn ghi nhớ đăng nhập thì lưu cookie 7 ngày
      if ($remember) {
        setcookie('admin_username', $username, time() + 604800, '/');
      } else {
        setcookie('admin_username', '', time() - 3600, '/');
      }
      header('Location: main.php');
      exit;
    } else {
      $error = 'Sai tên đăng nhập hoặc mật khẩu.';
    }
  }
} else {
  // Nếu có cookie thì tự động điền username
  if (isset($_COOKIE['admin_username'])) {
    $username = $_COOKIE['admin_username'];
  }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đăng nhập quản trị</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
      font-family: 'Roboto', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      width: 100%;
      max-width: 400px;
      padding: 2.5rem 2rem;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(44, 62, 80, 0.15);
      position: relative;
      overflow: hidden;
    }
    .login-card::before {
      content: "";
      position: absolute;
      left: -40px;
      top: -40px;
      width: 120px;
      height: 120px;
      background: rgba(76, 201, 240, 0.15);
      border-radius: 50%;
      z-index: 0;
    }
    .login-card h2 {
      font-weight: 700;
      margin-bottom: 1.5rem;
      color: #2d3436;
      letter-spacing: 1px;
    }
    .form-control {
      padding: 12px 14px;
      border-radius: 10px;
      font-size: 1rem;
      border: 1px solid #dfe6e9;
      box-shadow: none;
      transition: border-color 0.2s;
    }
    .form-control:focus {
      border-color: #74b9ff;
      box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.15);
    }
    .btn-primary {
      border-radius: 10px;
      padding: 12px;
      font-weight: 600;
      font-size: 1rem;
      background: linear-gradient(90deg, #74b9ff 0%, #81ecec 100%);
      border: none;
      box-shadow: 0 2px 8px rgba(76, 201, 240, 0.12);
      transition: background 0.2s;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #81ecec 0%, #74b9ff 100%);
    }
    .logo {
      width: 70px;
      margin-bottom: 12px;
      filter: drop-shadow(0 2px 6px rgba(76, 201, 240, 0.15));
    }
    .alert-danger {
      border-radius: 8px;
      font-size: 0.97rem;
      margin-bottom: 1rem;
    }
    .login-card .text-center {
      z-index: 1;
      position: relative;
    }
    .form-check-label {
      font-size: 0.98rem;
      color: #636e72;
      font-weight: 400;
      margin-left: 4px;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="text-center mb-3">
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="logo" alt="Logo">
      <h2>Đăng nhập quản trị</h2>
    </div>
    <?php if ($error): ?>
      <div class="alert alert-danger text-center py-2">
        <?= htmlentities($error) ?>
      </div>
    <?php endif; ?>
    <form method="post" autocomplete="off">
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập"
          value="<?= htmlentities($username) ?>">
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Mật khẩu">
      </div>
      <div class="mb-3 form-check">
        <input type="checkbox" name="remember" id="remember" class="form-check-input"
          <?= isset($_POST['remember']) || isset($_COOKIE['admin_username']) ? 'checked' : '' ?>>
        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Đăng nhập</button>
      </div>
    </form>
  </div>
</body>
</html>
