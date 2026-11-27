<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$base = '../';
if (current_user()) redirect('../index.php');
$pageTitle = 'Đăng ký - Tạp hóa Online';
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
                <p class="tagline">Tham gia cùng chúng tôi<br>– Mua sắm dễ dàng!</p>

                <ul class="auth-features">
                    <li><i class="fa-solid fa-gift"></i> Nhận ưu đãi thành viên mới</li>
                    <li><i class="fa-solid fa-clock-rotate-left"></i> Theo dõi lịch sử đơn hàng</li>
                    <li><i class="fa-solid fa-bell"></i> Cập nhật khuyến mãi nhanh nhất</li>
                </ul>
            </section>

            <!-- Cột phải -->
            <section class="auth-panel">
                <h1>Đăng ký</h1>
                <p class="subtitle">Tạo tài khoản mới để trải nghiệm dịch vụ</p>

                <form method="post" action="../actions/auth.php" id="registerForm">
                    <input type="hidden" name="action" value="register">

                    <div class="input-group">
                        <i class="fa-regular fa-user icon-left"></i>
                        <input type="text" name="full_name" placeholder="Họ và tên" required>
                    </div>

                    <div class="input-group">
                        <i class="fa-regular fa-envelope icon-left"></i>
                        <input type="text" name="account" placeholder="Số điện thoại / Email" required>
                    </div>

                    <div class="input-group">
                        <i class="fa-solid fa-lock icon-left"></i>
                        <input type="password" id="password" name="password" minlength="6" placeholder="Mật khẩu" required>
                    </div>

                    <div class="input-group">
                        <i class="fa-solid fa-shield-halved icon-left"></i>
                        <input type="password" id="confirm_password" name="confirm_password" minlength="6" placeholder="Xác nhận mật khẩu" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Đăng ký tài khoản</button>

                    <p class="auth-switch">Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
                </form>
            </section>

        </div>
    </main>

    <?php require __DIR__ . '/../includes/site-footer.php'; ?>
    <script src="../assets/js/auth.js"></script>
</body>
</html>
