<?php
session_start();
// Giả sử bạn đã lưu thông tin user vào session khi đăng nhập
// Ví dụ: $_SESSION['user'] = ['name' => 'duy thức', 'email' => 'duythuc@gmail.com'];
$user = isset($_SESSION['user']) ? $_SESSION['user'] : ['name' => '', 'email' => '', 'username' => '', 'phone' => ''];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cài đặt tài khoản</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4ade80 0%, #22c55e 50%, #16a34a 100%);
            font-family: 'Inter', sans-serif;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: float 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shimmer {
            0% { background-position: -200px 0; }
            100% { background-position: 200px 0; }
        }

        .settings-container {
            max-width: 440px;
            margin: 0 auto;
            animation: slideIn 0.6s ease-out;
        }

        .settings-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 
                0 20px 40px rgba(0,0,0,0.1),
                0 0 0 1px rgba(255,255,255,0.2);
            padding: 32px;
            position: relative;
            overflow: hidden;
        }

        .settings-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
            animation: shimmer 2s infinite;
        }

        .header-section {
            text-align: center;
            margin-bottom: 32px;
            position: relative;
        }

        .settings-title {
            font-size: 1.75rem;
            font-weight: 700;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .settings-subtitle {
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: #16a34a;
            font-size: 1rem;
            width: 16px;
            text-align: center;
        }

        .input-container {
            position: relative;
        }

        .form-control {
            width: 100%;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fff;
            position: relative;
        }

        .form-control:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
            outline: none;
            transform: translateY(-1px);
        }

        .form-control:hover {
            border-color: #16a34a;
        }

        .input-container::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #16a34a, #22c55e);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .form-control:focus + .input-container::after {
            width: 100%;
        }

        .message {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
            display: none;
            position: relative;
            overflow: hidden;
        }

        .message::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s ease;
        }

        .message.show::before {
            left: 100%;
        }

        .message.success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .message.error {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e9ecef, transparent);
            margin: 32px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 8px;
            height: 8px;
            background: #e9ecef;
            border-radius: 50%;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            text-align: center;
            flex: 1;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(22, 163, 74, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(22, 163, 74, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: #fff;
            color: #6c757d;
            border: 2px solid #e9ecef;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-secondary:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-decoration: none;
            color: #495057;
        }

        .btn-secondary:active {
            transform: translateY(0);
        }

        .btn i {
            font-size: 0.9rem;
        }

        /* Loading animation */
        .btn.loading {
            pointer-events: none;
        }

        .btn.loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive design */
        @media (max-width: 480px) {
            .settings-container {
                margin: 10px;
                max-width: none;
            }
            
            .settings-card {
                padding: 24px 20px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .settings-title {
                font-size: 1.5rem;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(22, 163, 74, 0.3);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(22, 163, 74, 0.5);
        }
    </style>
</head>
<body>
    <div class="settings-container">
        <div class="settings-card">
            <div class="header-section">
                <h2 class="settings-title">Account Settings</h2>
                <p class="settings-subtitle">Manage your personal information</p>
            </div>
            
            <form id="profileForm" autocomplete="off">
                <div class="form-group">
                    <label for="profileUsername" class="form-label">
                        <i class="fas fa-user"></i>Username
                    </label>
                    <div class="input-container">
                        <input type="text" class="form-control" id="profileUsername" name="username" 
                               value="<?php echo htmlspecialchars($user['username'] ?? ($_SESSION['username'] ?? '')); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="profileName" class="form-label">
                        <i class="fas fa-id-card"></i>Full Name
                    </label>
                    <div class="input-container">
                        <input type="text" class="form-control" id="profileName" name="name" 
                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="profileEmail" class="form-label">
                        <i class="fas fa-envelope"></i>Email Address
                    </label>
                    <div class="input-container">
                        <input type="email" class="form-control" id="profileEmail" name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="profilePhone" class="form-label">
                        <i class="fas fa-phone"></i>Phone Number
                    </label>
                    <div class="input-container">
                        <input type="tel" class="form-control" id="profilePhone" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ($_SESSION['phone'] ?? '')); ?>" required>
                    </div>
                </div>
                <div class="divider"></div>
                
                <div class="form-group">
                    <label for="profilePassword" class="form-label">
                        <i class="fas fa-lock"></i>Current Password
                    </label>
                    <div class="input-container">
                        <input type="password" class="form-control" id="profilePassword" name="password" 
                               autocomplete="current-password" placeholder="Leave blank if not changing">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="profileNewPassword" class="form-label">
                        <i class="fas fa-key"></i>New Password
                    </label>
                    <div class="input-container">
                        <input type="password" class="form-control" id="profileNewPassword" name="new_password" 
                               autocomplete="new-password" placeholder="Leave blank if not changing">
                    </div>
                </div>
                
                <div id="profileMsg" class="message"></div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Save Changes
                    </button>
                    <a href="../index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Go Back
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            var form = e.target;
            var formData = new FormData(form);
            var msgEl = document.getElementById('profileMsg');
            var submitBtn = form.querySelector('button[type="submit"]');
            
            // Add loading state
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>Saving...';
            
            // Gửi dữ liệu thực tế lên PHP để cập nhật
            fetch('update_profile.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                msgEl.style.display = 'block';
                msgEl.classList.add('show');
                if (data.success) {
                    msgEl.className = 'message success show';
                    msgEl.textContent = data.message;
                    setTimeout(() => location.reload(), 1500);
                } else {
                    msgEl.className = 'message error show';
                    msgEl.textContent = data.message;
                }
            })
            .catch(error => {
                msgEl.style.display = 'block';
                msgEl.className = 'message error show';
                msgEl.textContent = 'An error occurred, please try again.';
            })
            .finally(() => {
                // Remove loading state
                submitBtn.classList.remove('loading');
                submitBtn.innerHTML = '<i class="fas fa-save"></i>Save Changes';
            });
        });

        // Add input focus animations
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-1px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Add hover effects to buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            btn.addEventListener('mouseleave', function() {
                if (!this.classList.contains('loading')) {
                    this.style.transform = 'translateY(0)';
                }
            });
        });
    </script>
</body>
</html>