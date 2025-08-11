<!doctype html>
<html lang="en">
<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<?php
// Hiển thị thông báo đăng ký
if (isset($_GET['register'])) {
    if ($_GET['register'] === 'success') {
        echo "<div style='color: green;'>🎉 Đăng ký thành công! Bạn có thể đăng nhập.</div>";
    } elseif ($_GET['register'] === 'fail' && !empty($_SESSION['register_errors'])) {
        echo "<div style='color: red;'><ul>";
        foreach ($_SESSION['register_errors'] as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul></div>";
        unset($_SESSION['register_errors']);
    }
}
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VeganFresh - Thực phẩm chay tươi ngon, an toàn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/a4137b8c56.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    
    <style>
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }
        :root {
            --primary-green: #2d7d32;
            --light-green: #4caf50;
            --dark-green: #1b5e20;
            --accent-green: #66bb6a;
            --lime-green: #8bc34a;
            --fresh-green: #81c784;
            --mint-green: #a5d6a7;
            
            --primary-gradient: linear-gradient(135deg, #2d7d32 0%, #4caf50 100%);
            --secondary-gradient: linear-gradient(135deg, #66bb6a 0%, #81c784 100%);
            --success-gradient: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%);
            --dark-gradient: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
            --nature-gradient: linear-gradient(135deg, #4caf50 0%, #8bc34a 50%, #aed581 100%);
            
            --card-shadow: 0 10px 30px rgba(76, 175, 80, 0.1);
            --hover-shadow: 0 15px 40px rgba(76, 175, 80, 0.2);
            --border-radius: 20px;
            
            --text-dark: #2e7d32;
            --text-muted: #66bb6a;
        }
        
        * {
            font-family: 'Nunito', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f1f8e9 0%, #e8f5e8 100%);
            min-height: 100vh;
            color: var(--text-dark);
        }
        
        /* Modern Navigation */
        .navbar {
            background: var(--primary-gradient) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(76, 175, 80, 0.2);
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 900;
            font-size: 2rem;
            color: white !important;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
        }
        
        .navbar-brand .brand-icon {
            background: linear-gradient(45deg, #8bc34a, #aed581);
            padding: 0.5rem;
            border-radius: 50%;
            margin-right: 0.75rem;
            font-size: 1.2rem;
            color: var(--dark-green);
        }
        
        .nav-link {
            font-weight: 600;
            color: rgba(255,255,255,0.9) !important;
            transition: all 0.3s ease;
            position: relative;
            margin: 0 0.5rem;
            border-radius: 25px;
            padding: 0.5rem 1rem !important;
        }
        
        .nav-link:hover {
            color: var(--dark-green) !important;
            background: rgba(255,255,255,0.9);
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero-section {
            background: var(--nature-gradient);
            min-height: 70vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            margin-top: 76px;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="leaves" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M10,2 Q15,10 10,18 Q5,10 10,2" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23leaves)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-weight: 900;
            font-size: 3.8rem;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 2.5rem;
            font-weight: 500;
            line-height: 1.6;
        }
        
        .hero-stats {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .hero-stat {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            padding: 1rem 1.5rem;
            border-radius: 15px;
            text-align: center;
            color: white;
        }
        
        .hero-stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            display: block;
        }
        
        .hero-stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        /* Modern Cards */
        .product-card {
            background: #fff;
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            overflow: hidden;
            height: 100%;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: var(--hover-shadow);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--success-gradient);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }
        
        .product-card-img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: transform 0.4s ease;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }
        
        .product-card:hover .product-card-img {
            transform: scale(1.1);
        }
        
        .card-body {
            padding: 1.8rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: auto;
        }
        
        .product-title {
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
            line-height: 1.4;
        }
        
        .product-description {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.2rem;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            overflow: hidden;
        }
        
        .product-price {
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--primary-green);
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .price-unit {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 500;
        }
        
        .product-features {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.2rem;
            flex-wrap: wrap;
        }
        
        .product-feature {
            background: var(--mint-green);
            color: var(--dark-green);
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .add-to-cart-btn {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 0.9rem 1.8rem;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 1rem;
        }
        
        .add-to-cart-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(76, 175, 80, 0.4);
            color: white;
        }
        
        .add-to-cart-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .add-to-cart-btn:hover::before {
            left: 100%;
        }
        
        /* Category Sidebar */
        .category-card {
            background: #fff;
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            position: sticky;
            top: 100px;
        }
        
        .category-header {
            background: var(--primary-gradient);
            color: white;
            padding: 1.8rem;
            font-weight: 800;
            font-size: 1.3rem;
            border: none;
            text-align: center;
        }
        
        .category-item {
            padding: 1.2rem 1.8rem;
            border: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .category-item:last-child {
            border-bottom: none;
        }
        
        .category-item:hover {
            background: linear-gradient(135deg, #f1f8e9 0%, #e8f5e8 100%);
            transform: translateX(8px);
        }
        
        .category-item.active {
            background: var(--secondary-gradient) !important;
            color: white;
            transform: translateX(12px);
        }
        
        .category-link {
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: color 0.3s ease;
        }
        
        .category-item.active .category-link {
            color: white !important;
        }
        
        .category-link:hover {
            color: var(--primary-green);
        }
        
        .category-icon {
            margin-right: 1rem;
            color: var(--accent-green);
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        
        .category-item.active .category-icon {
            color: white !important;
        }
        
        /* Cart Icon */
        .cart-icon {
            position: relative;
            cursor: pointer;
            transition: transform 0.3s ease;
            background: rgba(255,255,255,0.2);
            padding: 0.8rem;
            border-radius: 50%;
            backdrop-filter: blur(10px);
        }
        
        .cart-icon:hover {
            transform: scale(1.1);
            background: rgba(255,255,255,0.3);
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--nature-gradient);
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            animation: pulse-green 2s infinite;
            box-shadow: 0 2px 10px rgba(139, 195, 74, 0.5);
        }
        
        @keyframes pulse-green {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(139, 195, 74, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(139, 195, 74, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(139, 195, 74, 0); }
        }
        
        /* User Dropdown */
        .user-dropdown {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 0.6rem 1.8rem;
            color: white;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        
        .user-dropdown:hover {
            background: rgba(255,255,255,0.9);
            color: var(--primary-green);
            transform: translateY(-2px);
        }
        
        /* Auth Buttons */
        .auth-btn {
            border: none;
            padding: 0.8rem 2.2rem;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 1rem;
        }
        
        .login-btn {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.4);
            color: white;
            backdrop-filter: blur(10px);
        }
        
        .login-btn:hover {
            background: white;
            color: var(--primary-green);
            transform: translateY(-2px);
        }
        
        .register-btn {
            background: var(--nature-gradient);
            color: white;
            margin-left: 1rem;
            box-shadow: 0 4px 15px rgba(139, 195, 74, 0.3);
        }
        
        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 195, 74, 0.5);
            color: white;
        }
        
        /* Section Titles */
        .section-title {
            font-weight: 900;
            font-size: 3rem;
            color: var(--text-dark);
            margin-bottom: 3.5rem;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 5px;
            background: var(--primary-gradient);
            border-radius: 3px;
        }
        
        .section-subtitle {
            text-align: center;
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-bottom: 3rem;
            font-weight: 500;
        }
        
        /* Hero Buttons */
        .hero-btn {
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .hero-btn-primary {
            background: white;
            color: var(--primary-green);
            border: none;
        }
        
        .hero-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.3);
            color: var(--primary-green);
        }
        
        .hero-btn-outline {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid rgba(255,255,255,0.4);
            backdrop-filter: blur(10px);
        }
        
        .hero-btn-outline:hover {
            background: white;
            color: var(--primary-green);
            transform: translateY(-3px);
        }
        
        /* Hero Icons */
        .hero-icon-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .hero-main-icon {
            font-size: 12rem;
            color: rgba(255,255,255,0.9);
            animation: float 3s ease-in-out infinite;
            filter: drop-shadow(0 10px 30px rgba(0,0,0,0.3));
        }
        
        .hero-floating-icon {
            position: absolute;
            color: rgba(255,255,255,0.7);
            animation: float-reverse 4s ease-in-out infinite;
        }
        
        .hero-floating-icon.icon-1 {
            top: 10%;
            left: 20%;
            font-size: 2.5rem;
            animation-delay: -1s;
        }
        
        .hero-floating-icon.icon-2 {
            top: 20%;
            right: 15%;
            font-size: 2rem;
            animation-delay: -2s;
        }
        
        .hero-floating-icon.icon-3 {
            bottom: 20%;
            left: 10%;
            font-size: 3rem;
            animation-delay: -0.5s;
        }
        
        .hero-floating-icon.icon-4 {
            bottom: 30%;
            right: 20%;
            font-size: 2.2rem;
            animation-delay: -1.5s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes float-reverse {
            0%, 100% { transform: translateY(-10px); }
            50% { transform: translateY(10px); }
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }
        
        .empty-state i {
            font-size: 5rem;
            margin-bottom: 2rem;
            opacity: 0.6;
            color: var(--accent-green);
        }
        
        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 50px;
            height: 50px;
            border: 4px solid rgba(76, 175, 80, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary-green);
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        
        .modal-header {
            background: var(--primary-gradient);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }
        
        .form-control {
            border: 2px solid #e8f5e8;
            border-radius: 15px;
            padding: 0.8rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--accent-green);
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
        
        .input-group-text {
            background: #f1f8e9;
            border: 2px solid #e8f5e8;
            color: var(--text-muted);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.8rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .navbar-brand {
                font-size: 1.6rem;
            }
            
            .hero-stats {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-main-icon {
                font-size: 8rem;
            }
            
            .category-card {
                position: static;
                margin-bottom: 2rem;
            }
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f8e9;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--nature-gradient);
        }
        
        /* Additional Vegan Theme Elements */
        .organic-badge {
            background: linear-gradient(45deg, #8bc34a, #aed581);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: 0 2px 10px rgba(139, 195, 74, 0.3);
        }
        
        .fresh-indicator {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 12px;
            height: 12px;
            background: #4caf50;
            border-radius: 50%;
            animation: pulse-green 2s infinite;
        }
        
        .nutrition-info {
            background: linear-gradient(135deg, #f1f8e9 0%, #e8f5e8 100%);
            padding: 1rem;
            border-radius: 12px;
            margin: 1rem 0;
            border-left: 4px solid var(--primary-green);
        }
        
        .vegan-certified {
            display: inline-flex;
            align-items: center;
            background: var(--success-gradient);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: 0.5rem;
        }
        
        .vegan-certified i {
            margin-right: 0.3rem;
        }
        /* Additional Footer Styles */
        .hover-link {
            transition: all 0.3s ease;
        }
        
        .hover-link:hover {
            color: var(--accent-green) !important;
            transform: translateX(5px);
        }
        
        .hover-scale {
            transition: all 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.2);
            color: var(--accent-green) !important;
        }
        
        /* Back to Top Button */
        #backToTop.show {
            opacity: 1 !important;
            visibility: visible !important;
        }
        
        #backToTop:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(76, 175, 80, 0.5);
        }
        
        /* About Section Animations */
        .about-feature {
            transition: all 0.3s ease;
        }
        
        .about-feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(76, 175, 80, 0.2);
        }

        /* Fix hero-section overlap with navbar */
        .hero-section {
            margin-top: 110px;
        }
        @media (max-width: 768px) {
            .hero-section {
                margin-top: 90px;
            }
        }
    </style>
</head>

<body>
    <!-- Modern Navigation -->
    <nav class="navbar fixed-top navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <div class="brand-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                VeganFresh
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-home me-2"></i>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#productSection" id="productNavBtn"><i class="fas fa-carrot me-2"></i>Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#aboutSection"><i class="fas fa-user-circle me-2"></i>About</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    <!-- Cart Icon -->
                    <div class="cart-icon" data-bs-toggle="modal" data-bs-target="#cartModal">
                        <i class="fas fa-shopping-basket fa-lg text-white"></i>
                        <span class="cart-badge">0</span>
                    </div>
                    
                    <!-- User Authentication -->
                    <?php if (isset($_SESSION['username'])): ?>
                        <div class="dropdown">
                            <button class="user-dropdown dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($_SESSION['user']['name'] ?? $_SESSION['username']); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text fw-bold">Hello, <?php echo htmlspecialchars($_SESSION['user']['name'] ?? $_SESSION['fullname'] ?? $_SESSION['username']); ?></span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="user/settings.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
                                <li><a class="dropdown-item" href="user/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <button class="auth-btn login-btn" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                        <button class="auth-btn register-btn" data-bs-toggle="modal" data-bs-target="#registerModal" type="button">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content animate__animated animate__fadeInLeft">
                        <h1 class="hero-title">Fresh, Clean Vegan Food</h1>
                        <p class="hero-subtitle">Discover a world of diverse, nutritious vegan foods. 100% natural, no preservatives, eco-friendly.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <button class="btn hero-btn hero-btn-primary">
                                <i class="fas fa-leaf me-2"></i>Explore Now
                            </button>
                            <button class="btn hero-btn hero-btn-outline">
                                <i class="fas fa-award me-2"></i>Organic Products
                            </button>
                        </div>
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="hero-stat-number">100%</span>
                                <span class="hero-stat-label">Vegan</span>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-stat-number">24/7</span>
                                <span class="hero-stat-label">Delivery</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-icon-container animate__animated animate__fadeInRight">
                        <i class="fas fa-apple-alt hero-main-icon"></i>
                        <i class="fas fa-carrot hero-floating-icon icon-1"></i>
                        <i class="fas fa-pepper-hot hero-floating-icon icon-2"></i>
                        <i class="fas fa-seedling hero-floating-icon icon-3"></i>
                        <i class="fas fa-leaf hero-floating-icon icon-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container py-5" id="productSection">
        <div class="row">
            <!-- Category Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="category-card animate__animated animate__fadeInUp">
                    <div class="category-header">
                        <i class="fas fa-list-ul me-2"></i>Vegan Food Categories
                    </div>
                    <div class="category-body">
                        <?php
                        require_once __DIR__ . '/include/connect.inc.php';
                        $result = $conn->query("SELECT id, name FROM categories");
                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                        ?>
                            <div class="category-item" onclick="filterByCategory(<?php echo $row['id']; ?>)">
                                <a href="#" class="category-link">
                                    <i class="fas fa-leaf category-icon"></i>
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </a>
                            </div>
                        <?php endwhile; else: ?>
                            <div class="category-item">
                                <span class="text-muted">No categories</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-lg-9">
                <h2 class="section-title animate__animated animate__fadeInDown">Featured Vegan Products</h2>
                <p class="section-subtitle animate__animated animate__fadeInUp">Fresh, nutritious vegan foods carefully selected for your health</p>
                
                <div class="row justify-content-center">
    <div class="col-12">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 g-4" id="productList">
            <!-- Sản phẩm sẽ được render ở đây bằng JS -->
        </div>
    </div>
</div>
                <script>
                // Đảm bảo renderProducts được định nghĩa trước khi gọi
                function renderProducts(products) {
                    console.log('Products received:', products);
                    const productList = document.getElementById('productList');
                    let html = '';
                    if (!products || products.length === 0) {
                        html = `
                            <div class="col-12">
                                <div class="empty-state animate__animated animate__fadeIn">
                                    <i class="fas fa-leaf"></i>
                                    <h5>No products available</h5>
                                    <p>Please select another category or check back later.</p>
                                </div>
                            </div>
                        `;
                    } else {
                        products.forEach((product, index) => {
                            // Generate random vegan features for demo
                            const features = ['Organic', '100% Vegan', 'Fresh', 'Non-GMO', 'Natural'];
                            const randomFeatures = features.sort(() => 0.5 - Math.random()).slice(0, 2);
                            html += `
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                                    <div class="product-card animate__animated animate__fadeInUp" style="animation-delay: ${index * 0.1}s">
                                        <div class="product-badge">
                                            <i class="fas fa-leaf me-1"></i>Fresh
                                        </div>
                                        <div class="fresh-indicator"></div>
                                        <img src="uploads/${product.thumbnail}" class="product-card-img" alt="${product.name}">
                                        <div class="card-body">
                                            <h5 class="product-title">${product.name}</h5>
                                            <div class="product-features">
                                                ${randomFeatures.map(feature => `<span class="product-feature">${feature}</span>`).join('')}
                                            </div>
                                            <p class="product-description">${product.descriptions}</p>
                                            <div class="product-price">
                                                ${parseInt(product.price).toLocaleString()}₫
                                                <span class="price-unit">/serving</span>
                                            </div>
                                            <div class="mb-2">
                                                <span class="badge bg-secondary">Kho: ${product.stock ?? 0}</span>
                                            </div>
                                            <div class="mb-3">
                                                <span class="organic-badge">
                                                    <i class="fas fa-certificate me-1"></i>${product.category_name ?? 'Organic'}
                                                </span>
                                            </div>
                                            <button class="add-to-cart-btn w-100" onclick="addToCart(${index})">
                                                <i class="fas fa-shopping-basket me-2"></i>Add to cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }
                    productList.innerHTML = html;
                    currentProducts = products;
                }

                // Tự động load sản phẩm khi vào trang
                document.addEventListener('DOMContentLoaded', function() {
                    const productList = document.getElementById('productList');
                    productList.innerHTML = `
                        <div class="col-12 text-center py-5">
                            <div class="loading"></div>
                            <p class="mt-3 text-muted">Loading vegan products...</p>
                        </div>
                    `;
                    fetch('api/books_by_subject.php')
                        .then(res => res.json())
                        .then(data => {
                            if (data && data.products) {
                                renderProducts(data.products);
                            } else {
                                renderProducts([]);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            productList.innerHTML = `
                                <div class="col-12">
                                    <div class="empty-state">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <h5>Failed to load products</h5>
                                        <p>Please try again later.</p>
                                    </div>
                                </div>
                            `;
                        });
                });
                </script>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title w-100 text-center fw-bold fs-3 text-white">
                        <i class="fas fa-leaf me-2"></i>Welcome back
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div class="d-inline-block p-3 rounded-circle" style="background: var(--primary-gradient);">
                            <i class="fas fa-user fa-2x text-white"></i>
                        </div>
                    </div>
                    <form>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text border-0">
                                    <i class="fas fa-user text-success"></i>
                                </span>
                                <input type="text" class="form-control border-0" placeholder="Username" id="loginUsername">
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="input-group">
                                <span class="input-group-text border-0">
                                    <i class="fas fa-lock text-success"></i>
                                </span>
                                <input type="password" class="form-control border-0" placeholder="Password" id="loginPassword">
                                <span class="input-group-text border-0 cursor-pointer" onclick="togglePassword('loginPassword', this)">
                                    <i class="fas fa-eye-slash text-success"></i>
                                </span>
                            </div>
                        </div>
                        <button type="button" onclick="submitLoginForm()" class="btn w-100 py-3 rounded-pill fw-bold fs-5" style="background: var(--primary-gradient); color: white;">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>
                    <div class="text-center mt-4">
                        <a href="#" class="text-decoration-none" style="color: var(--text-muted);">Forgot password?</a>
                    </div>
                    <div class="text-center mt-3">
                        <p class="text-muted mb-2">Don't have an account?</p>
                        <button type="button" 
                                class="btn btn-outline-success rounded-pill px-4"
                                data-bs-dismiss="modal" 
                                data-bs-toggle="modal" 
                                data-bs-target="#registerModal">
                            <i class="fas fa-user-plus me-2"></i>Create account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title w-100 text-center fw-bold fs-3 text-white">
                        <i class="fas fa-seedling me-2"></i>Create a VeganFresh Account
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div class="d-inline-block p-3 rounded-circle" style="background: var(--primary-gradient);">
                            <i class="fas fa-user-plus fa-2x text-white"></i>
                        </div>
                    </div>
                    <form id="registerForm" method="POST" action="user/register.php">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text border-0">
                                    <i class="fas fa-user text-success"></i>
                                </span>
                                <input type="text" class="form-control border-0" placeholder="Username" id="registerUsername" name="username" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text border-0">
                                    <i class="fas fa-lock text-success"></i>
                                </span>
                                <input type="password" class="form-control border-0" placeholder="Password" id="registerPassword" name="password" required>
                                <span class="input-group-text border-0 cursor-pointer" onclick="togglePassword('registerPassword', this)">
                                    <i class="fas fa-eye-slash text-success"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text border-0">
                                    <i class="fas fa-lock text-success"></i>
                                </span>
                                <input type="password" class="form-control border-0" placeholder="Confirm password" id="confirmPassword" required>
                                <span class="input-group-text border-0 cursor-pointer" onclick="togglePassword('confirmPassword', this)">
                                    <i class="fas fa-eye-slash text-success"></i>
                                </span>
                            </div>
                            <div id="passwordMatch" class="mt-1"></div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text border-0">
                                    <i class="fas fa-id-card text-success"></i>
                                </span>
                                <input type="text" class="form-control border-0" placeholder="Full name" id="registerName" name="name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text border-0">
                                    <i class="fas fa-phone text-success"></i>
                                </span>
                                <input type="tel" class="form-control border-0" placeholder="Phone number" id="registerPhone" name="phone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text border-0">
                                    <i class="fas fa-envelope text-success"></i>
                                </span>
                                <input type="email" class="form-control border-0" placeholder="Email" id="registerEmail" name="email" required>
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                            <label class="form-check-label" for="agreeTerms">
                                I agree to the <a href="#" class="text-success text-decoration-underline">Terms of Service</a> and <a href="#" class="text-success text-decoration-underline">Privacy Policy</a>.
                            </label>
                        </div>
                        <button type="submit" class="btn w-100 py-3 rounded-pill fw-bold fs-5" style="background: var(--nature-gradient); color: white;">
                            <i class="fas fa-user-plus me-2"></i>Create account
                        </button>
                        <div class="text-center mt-3">
                            <p class="text-muted mb-2">Already have an account?</p>
                            <button type="button" class="btn btn-outline-success rounded-pill px-4" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold fs-3 text-white">
                        <i class="fas fa-shopping-basket me-2"></i>Your Cart
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="cartItemsList">
                        <div class="empty-state">
                            <i class="fas fa-shopping-basket"></i>
                            <h5>Your cart is empty</h5>
                            <p>Add your favorite vegan products to get started!</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-success rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-arrow-left me-2"></i>Continue shopping
                    </button>
                    <button type="button" class="btn rounded-pill px-4" id="checkoutBtn" disabled style="background: var(--primary-gradient); color: white;">
                        <i class="fas fa-credit-card me-2"></i>Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- About Us Section -->
    <section id="aboutSection" class="py-5" style="background: linear-gradient(135deg, #f1f8e9 0%, #dcedc8 100%);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="animate__animated animate__fadeInLeft">
                        <h2 class="display-4 fw-bold mb-4" style="color: var(--text-dark);">
                            <i class="fas fa-heart me-3" style="color: var(--primary-green);"></i>
                            About VeganFresh
                        </h2>
                        <p class="lead mb-4" style="color: var(--text-muted); line-height: 1.8;">
                            We are a team passionate about vegan food, committed to bringing you the freshest products from nature. With over 10 years of experience in the organic food industry.
                        </p>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-6">
                                <div class="text-center p-3 rounded-3" style="background: rgba(76, 175, 80, 0.1);">
                                    <div class="fw-bold fs-3" style="color: var(--primary-green);">10+</div>
                                    <div class="small text-muted">Years of experience</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 rounded-3" style="background: rgba(139, 195, 74, 0.1);">
                                    <div class="fw-bold fs-3" style="color: var(--primary-green);">5000+</div>
                                    <div class="small text-muted">Satisfied customers</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle me-2" style="color: var(--primary-green);"></i>
                                <span class="fw-semibold">100% Organic</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-leaf me-2" style="color: var(--accent-green);"></i>
                                <span class="fw-semibold">Non-GMO</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-heart me-2" style="color: var(--lime-green);"></i>
                                <span class="fw-semibold">Eco-friendly</span>
                            </div>
                        </div>

                        <button class="btn btn-lg rounded-pill px-4 py-3 fw-bold" style="background: var(--primary-gradient); color: white;">
                            <i class="fas fa-info-circle me-2"></i>Learn more
                        </button>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="animate__animated animate__fadeInRight">
                        <div class="position-relative text-center">
                            <!-- Main circle with gradient background -->
                            <div class="d-inline-block p-5 rounded-circle position-relative" 
                                 style="background: var(--nature-gradient); box-shadow: 0 20px 60px rgba(76, 175, 80, 0.3);">
                                <i class="fas fa-seedling fa-5x text-white"></i>
                                
                                <!-- Floating elements around the main circle -->
                                <div class="position-absolute" style="top: -10px; left: -10px;">
                                    <div class="bg-white rounded-circle p-3 shadow-sm animate__animated animate__pulse animate__infinite">
                                        <i class="fas fa-apple-alt fa-lg" style="color: var(--primary-green);"></i>
                                    </div>
                                </div>
                                
                                <div class="position-absolute" style="top: -10px; right: -10px;">
                                    <div class="bg-white rounded-circle p-3 shadow-sm animate__animated animate__pulse animate__infinite" style="animation-delay: 0.5s;">
                                        <i class="fas fa-carrot fa-lg" style="color: var(--accent-green);"></i>
                                    </div>
                                </div>
                                
                                <div class="position-absolute" style="bottom: -10px; left: 20px;">
                                    <div class="bg-white rounded-circle p-3 shadow-sm animate__animated animate__pulse animate__infinite" style="animation-delay: 1s;">
                                        <i class="fas fa-pepper-hot fa-lg" style="color: var(--lime-green);"></i>
                                    </div>
                                </div>
                                
                                <div class="position-absolute" style="bottom: -10px; right: 20px;">
                                    <div class="bg-white rounded-circle p-3 shadow-sm animate__animated animate__pulse animate__infinite" style="animation-delay: 1.5s;">
                                        <i class="fas fa-leaf fa-lg" style="color: var(--fresh-green);"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Values Section -->
    <section class="py-5" style="background: white;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title animate__animated animate__fadeInDown">Our Mission</h2>
                <p class="section-subtitle animate__animated animate__fadeInUp">
                    Bringing a green, healthy, and sustainable lifestyle to every family in Vietnam
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="text-center p-4 h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                        <div class="mb-4">
                            <div class="d-inline-block p-4 rounded-circle" style="background: var(--secondary-gradient);">
                                <i class="fas fa-leaf fa-3x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--text-dark);">100% Natural</h4>
                        <p style="color: var(--text-muted); line-height: 1.7;">
                            All products are grown and processed organically, without harmful chemicals or preservatives.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="text-center p-4 h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                        <div class="mb-4">
                            <div class="d-inline-block p-4 rounded-circle" style="background: var(--success-gradient);">
                                <i class="fas fa-shipping-fast fa-3x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--text-dark);">Fast Delivery</h4>
                        <p style="color: var(--text-muted); line-height: 1.7;">
                            Our 24/7 delivery system ensures products are always fresh when they reach you. Free shipping within the city.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="text-center p-4 h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">
                        <div class="mb-4">
                            <div class="d-inline-block p-4 rounded-circle" style="background: var(--nature-gradient);">
                                <i class="fas fa-shield-alt fa-3x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--text-dark);">Quality Assurance</h4>
                        <p style="color: var(--text-muted); line-height: 1.7;">
                            Every product is strictly checked for quality and food safety before reaching customers.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5" style="background: var(--dark-gradient); color: white;">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="mb-4">
                        <h5 class="fw-bold fs-3 mb-3">
                            <div class="brand-icon d-inline-block me-2">
                                <i class="fas fa-leaf"></i>
                            </div>
                            VeganFresh
                        </h5>
                        <p class="mb-4" style="color: rgba(255,255,255,0.8); line-height: 1.7;">
                            Vietnam's leading vegan food store, committed to providing high-quality, safe, and eco-friendly products.
                        </p>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-white fs-4 hover-scale">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="#" class="text-white fs-4 hover-scale">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="text-white fs-4 hover-scale">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="#" class="text-white fs-4 hover-scale">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-2">
                    <h6 class="fw-bold mb-3">Products</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Fresh Vegetables</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Organic Fruits</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Beans & Nuts</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Processed Foods</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Natural Spices</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Customer Support</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Order Guide</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Shipping Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Return Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">FAQ</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-link">Contact Support</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Contact</h6>
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-map-marker-alt me-2" style="color: var(--accent-green);"></i>
                            <span class="text-white-50">O Mon Ward, Can Tho City</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-phone me-2" style="color: var(--accent-green);"></i>
                            <span class="text-white-50">0868894939</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-envelope me-2" style="color: var(--accent-green);"></i>
                            <span class="text-white-50">hello@veganfresh.vn</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock me-2" style="color: var(--accent-green);"></i>
                            <span class="text-white-50">24/7 - Always available</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-white-50">
                        © 2025 VeganFresh. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex justify-content-md-end gap-4 mt-3 mt-md-0">
                        <a href="#" class="text-white-50 text-decoration-none hover-link">Terms of Use</a>
                        <a href="#" class="text-white-50 text-decoration-none hover-link">Privacy Policy</a>
                        <a href="#" class="text-white-50 text-decoration-none hover-link">Cookies</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-lg rounded-circle position-fixed" 
            style="bottom: 30px; right: 30px; background: var(--primary-gradient); color: white; 
                   width: 60px; height: 60px; z-index: 1000; opacity: 0; visibility: hidden !important;
                   transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(76, 175, 80, 0.3);">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Cuộn mượt đến phần sản phẩm khi bấm nút trên header
        document.addEventListener('DOMContentLoaded', function() {
            const productNavBtn = document.getElementById('productNavBtn');
            if (productNavBtn) {
                productNavBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const section = document.getElementById('productSection');
                    if (section) {
                        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            }
        });
        // Global variables
        let cart = [];
        let currentProducts = [];
        // Biến kiểm tra đăng nhập (nhúng PHP vào JS)
        const isLoggedIn = <?php echo isset($_SESSION['username']) ? 'true' : 'false'; ?>;

        // Render products function
        function renderProducts(products) {
            console.log('Products received:', products);
            const productList = document.getElementById('productList');
            let html = '';
            
            if (!products || products.length === 0) {
                html = `
                    <div class="col-12">
                        <div class="empty-state animate__animated animate__fadeIn">
                            <i class="fas fa-leaf"></i>
                            <h5>No products available</h5>
                            <p>Please select another category or check back later.</p>
                        </div>
                    </div>
                `;
            } else {
                products.forEach((product, index) => {
                    // Generate random vegan features for demo
                    const features = ['Organic', '100% Vegan', 'Fresh', 'Non-GMO', 'Natural'];
                    const randomFeatures = features.sort(() => 0.5 - Math.random()).slice(0, 2);
                    html += `
                        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                            <div class="product-card animate__animated animate__fadeInUp" style="animation-delay: ${index * 0.1}s">
                                <div class="product-badge">
                                    <i class="fas fa-leaf me-1"></i>Fresh
                                </div>
                                <div class="fresh-indicator"></div>
                                <img src="uploads/${product.thumbnail}" class="product-card-img" alt="${product.name}">
                                <div class="card-body">
                                    <h5 class="product-title">${product.name}</h5>
                                    <div class="product-features">
                                        ${randomFeatures.map(feature => `<span class="product-feature">${feature}</span>`).join('')}
                                    </div>
                                    <p class="product-description">${product.descriptions}</p>
                                    <div class="product-price">
                                        ${parseInt(product.price).toLocaleString()}₫
                                        <span class="price-unit">/serving</span>
                                    </div>
                                    <div class="mb-2">
                                        <span class="badge bg-secondary">In stock: ${product.stock ?? 0} servings</span>
                                    </div>
                                    <div class="mb-3">
                                        <span class="organic-badge">
                                            <i class="fas fa-certificate me-1"></i>${product.category_name ?? 'Organic'}
                                        </span>
                                    </div>
                                    <button class="add-to-cart-btn w-100" onclick="addToCart(${index})">
                                        <i class="fas fa-shopping-basket me-2"></i>Add to cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            productList.innerHTML = html;
            currentProducts = products;
        }

        // Filter products by category
        function filterByCategory(categoryId) {
            const productList = document.getElementById('productList');
            productList.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="loading"></div>
                    <p class="mt-3 text-muted">Đang tải sản phẩm chay...</p>
                </div>
            `;
            
            fetch('api/books_by_subject.php?category_id=' + categoryId)
                .then(res => res.json())
                .then(data => {
                    renderProducts(data.products);
                })
                .catch(error => {
                    console.error('Error:', error);
                    productList.innerHTML = `
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="fas fa-exclamation-triangle"></i>
                                <h5>Lỗi tải sản phẩm</h5>
                                <p>Vui lòng thử lại sau.</p>
                            </div>
                        </div>
                    `;
                });
        }

        // Add to cart function
        function addToCart(productIndex) {
            if (!currentProducts[productIndex]) return;
            if (!isLoggedIn) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Login required',
                    text: 'Please log in to add products to the cart.',
                    confirmButtonColor: '#4caf50',
                    confirmButtonText: 'Login now',
                    showCancelButton: true,
                    cancelButtonText: 'Cancel',
                    cancelButtonColor: '#d33'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (window.bootstrap && bootstrap.Modal) {
                            const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                            loginModal.show();
                        } else {
                            document.getElementById('loginModal').style.display = 'block';
                        }
                    }
                });
                return;
            }
            // Nếu đã đăng nhập, thêm sản phẩm vào giỏ
            const product = currentProducts[productIndex];
            const existingItem = cart.find(item => item.id === productIndex);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: productIndex,
                    name: product.name,
                    price: parseInt(product.price),
                    image: product.thumbnail,
                    quantity: 1
                });
            }
            updateCartUI();
            showAddToCartAnimation();
        }

        // Update cart UI
        function updateCartUI() {
            const cartBadge = document.querySelector('.cart-badge');
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartBadge.textContent = totalItems;
            
            updateCartModal();
        }

        // Update cart modal
        function updateCartModal() {
            const cartItemsList = document.getElementById('cartItemsList');
            const checkoutBtn = document.getElementById('checkoutBtn');
            
            if (cart.length === 0) {
                cartItemsList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-shopping-basket"></i>
                        <h5>Cart is empty</h5>
                        <p>Add your favorite vegan products to get started!</p>
                    </div>
                `;
                checkoutBtn.disabled = true;
                return;
            }
            
            let total = 0;
            let html = '<div class="row g-3">';
            
            cart.forEach(item => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                
                html += `
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 border rounded-3" style="background: #f1f8e9;">
                            <img src="uploads/${item.image}" alt="${item.name}" 
                                 class="rounded me-3" style="width: 60px; height: 80px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold" style="color: var(--text-dark);">${item.name}</h6>
                                <div class="mb-1">
                                    <span class="vegan-certified">
                                        <i class="fas fa-leaf"></i>100% Vegan
                                    </span>
                                </div>
                                <p class="mb-1 text-muted small">${item.price.toLocaleString()}₫ × ${item.quantity}</p>
                                <p class="mb-0 fw-bold text-success">${subtotal.toLocaleString()}₫</p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-outline-success rounded-pill" onclick="updateQuantity(${item.id}, -1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="fw-bold px-2" style="color: var(--primary-green);">${item.quantity}</span>
                                <button class="btn btn-sm btn-outline-success rounded-pill" onclick="updateQuantity(${item.id}, 1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger rounded-pill ms-2" onclick="removeFromCart(${item.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            html += `
                <div class="border-top pt-3 mt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Total:</h4>
                        <h4 class="mb-0 fw-bold" style="color: var(--primary-green);">${total.toLocaleString()}₫</h4>
                    </div>
                    <div class="mt-2 text-center">
                        <small class="text-success">
                            <i class="fas fa-leaf me-1"></i>Free shipping for orders over 500,000₫
                        </small>
                    </div>
                </div>
            `;
            
            cartItemsList.innerHTML = html;
            checkoutBtn.disabled = false;
        }

        // Update quantity
        function updateQuantity(itemId, change) {
            const item = cart.find(item => item.id === itemId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(itemId);
                } else {
                   
                    updateCartUI();
                }
            }
        }

        // Remove from cart
        function removeFromCart(itemId) {
            cart = cart.filter(item => item.id !== itemId);
            updateCartUI();
        }

        // Show add to cart animation
        function showAddToCartAnimation() {
            const cartIcon = document.querySelector('.cart-icon');
            cartIcon.classList.add('animate__animated', 'animate__bounce');
            setTimeout(() => {
                cartIcon.classList.remove('animate__animated', 'animate__bounce');
            }, 1000);
        }

        // Toggle password visibility
        function togglePassword(inputId, iconElement) {
            const input = document.getElementById(inputId);
            const icon = iconElement.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        // Submit login form
        function submitLoginForm() {
            const username = document.getElementById('loginUsername').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!username || !password) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing information',
                    text: 'Please enter your username and password.',
                    confirmButtonColor: '#4caf50'
                });
                return;
            }
            
            // Show loading
            Swal.fire({
                title: 'Logging in...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({

                url: 'user/login.php',
                type: 'POST',

                data: { username, password },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (typeof response === 'object' && response !== null && 'success' in response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Welcome!',
                                text: 'Login successful.',
                                confirmButtonColor: '#4caf50',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Login failed',
                                text: response.message || 'Incorrect username or password.',
                                confirmButtonColor: '#4caf50'
                            });
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'System error',
                            text: 'Invalid response from server. Please try again.',
                            confirmButtonColor: '#4caf50'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection error',
                        text: 'Cannot connect to server. Please try again.',
                        confirmButtonColor: '#4caf50'
                    });
                }
            });
        }

        // Password strength checker
        function checkPasswordStrength(password) {
            let strength = 0;
            let text = '';
            let color = '';

            if (password.length >= 8) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;

            if (strength === 0) {
                text = 'Enter password';
                color = '#dc3545';
            } else if (strength <= 25) {
                text = 'Weak password';
                color = '#dc3545';
            } else if (strength <= 50) {
                text = 'Fair password';
                color = '#ffc107';
            } else if (strength <= 75) {
                text = 'Good password';
                color = '#17a2b8';
            } else {
                text = 'Strong password';
                color = '#4caf50';
            }

            return { strength, text, color };
        }

        // Validate password match
        function validatePasswordMatch() {
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const matchDiv = document.getElementById('passwordMatch');

            if (confirmPassword === '') {
                matchDiv.innerHTML = '';
                return true;
            }

            if (password === confirmPassword) {
                matchDiv.innerHTML = '<small class="text-success"><i class="fas fa-check me-1"></i>Passwords match</small>';
                return true;
            } else {
                matchDiv.innerHTML = '<small class="text-danger"><i class="fas fa-times me-1"></i>Passwords do not match</small>';
                return false;
            }
        }

        // Submit register form
        function submitRegisterForm(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            // Lấy dữ liệu từ form
            const username = formData.get('username');
            const password = formData.get('password');
            const name = formData.get('name');
            const phone = formData.get('phone');
            const email = formData.get('email');
            const confirmPassword = document.getElementById('confirmPassword').value;
            const agreeTerms = document.getElementById('agreeTerms').checked;

            // Kiểm tra dữ liệu
            if (!username || !password || !name || !phone || !email) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing information',
                    text: 'Please fill in all required fields.',
                    confirmButtonColor: '#4caf50'
                });
                return;
            }
            if (password !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Passwords do not match',
                    text: 'Please check your password.',
                    confirmButtonColor: '#4caf50'
                });
                return;
            }
            if (!agreeTerms) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Terms not agreed',
                    text: 'You must agree to the terms of service and privacy policy.',
                    confirmButtonColor: '#4caf50'
                });
                return;
            }

            // Hiển thị loading
            Swal.fire({
                title: 'Creating account...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            // Gửi AJAX đăng ký
            $.ajax({
                url: 'user/register.php',
                type: 'POST',
                data: {
                    username: username,
                    password: password,
                    name: name,
                    phone: phone,
                    email: email
                },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (typeof response === 'object' && response !== null && 'success' in response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Registration successful!',
                                text: 'You can now log in.',
                                confirmButtonColor: '#4caf50',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Registration failed',
                                text: response.message || 'Account already exists or an error occurred.',
                                confirmButtonColor: '#4caf50'
                            });
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'System error',
                            text: 'Invalid response from server. Please try again.',
                            confirmButtonColor: '#4caf50'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection error',
                        text: 'Cannot connect to server. Please try again.',
                        confirmButtonColor: '#4caf50'
                    });
                }
            });
        }
        // Gắn sự kiện submit cho form đăng ký nếu có

if (document.getElementById('registerForm')) {
    document.getElementById('registerForm').addEventListener('submit', submitRegisterForm);
}
</script>
</body>
</html>
<script>

</script>
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
        modal.addEventListener('shown.bs.modal', function() {
            this.removeAttribute('aria-hidden');
            const firstFocusableElement = this.querySelector('input, button, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (firstFocusableElement) {
                setTimeout(() => {
                    firstFocusableElement.focus();
                }, 100);
            }
        });
        modal.addEventListener('hidden.bs.modal', function() {
            this.setAttribute('aria-hidden', 'true');
        });
        modal.addEventListener('show.bs.modal', function() {
            this.removeAttribute('aria-hidden');
        });
    });
});