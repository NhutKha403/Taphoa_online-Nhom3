<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$base = '../';
if (current_user()) redirect('../index.php');
$pageTitle = 'Đăng nhập - Tạp hóa Online';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-index.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body class="auth-page">
    <?php require __DIR__ . '/../includes/site-header.php'; ?>

    <main class="auth-main">
        <div class="auth-wrapper">
            <!-- Cột trái -->
            <section class="auth-side">
                <h2>Tạp hóa Online</h2>
                <p class="tagline">Đồ dùng thiết yếu<br>– Giao tận nơi!</p>

                <ul class="auth-features">
                    <li><i class="fa-solid fa-truck"></i> Giao hàng nhanh</li>
                    <li><i class="fa-solid fa-circle-check"></i> Sản phẩm chất lượng</li>
                    <li><i class="fa-solid fa-heart"></i> Giá cả hợp lý</li>
                </ul>
            </section>

            <!-- Cột phải -->
            <section class="auth-panel">
                <h1>Đăng nhập</h1>
                <p class="subtitle">Vui lòng nhập thông tin để tiếp tục</p>

                <form method="post" action="../actions/auth.php">
                    <input type="hidden" name="action" value="login">

                    <div class="input-group">
                        <i class="fa-regular fa-envelope icon-left"></i>
                        <input type="text" name="account" placeholder="Số điện thoại / Email" required>
                    </div>

                    <div class="input-group">
                        <i class="fa-solid fa-lock icon-left"></i>
                        <input type="password" id="password" name="password" placeholder="Mật khẩu" required>
                        <button type="button" class="toggle-password" data-target="password" aria-label="Ẩn/hiện mật khẩu">
                            <i class="fa-solid fa-eye-slash"></i>
                        </button>
                    </div>

                    <button type="submit" class="btn btn-primary">Đăng nhập</button>

                    <div class="auth-options">
                        <label><input type="checkbox" name="remember" checked> Ghi nhớ tài khoản</label>
                        <a href="#" onclick="alert('Chức năng đang được phát triển. Vui lòng liên hệ hotline 1900 6868.');return false;">Quên mật khẩu?</a>
                    </div>

                    <div class="divider">Hoặc</div>

                    <a href="register.php" class="btn btn-outline">
                        <i class="fa-solid fa-user-plus"></i> Đăng ký tài khoản
                    </a>
                </form>
            </section>
        </div>
    </main>
    <?php require __DIR__ . '/../includes/site-footer.php'; ?>
    <script src="../assets/js/auth.js"></script>
</body>
</html>
