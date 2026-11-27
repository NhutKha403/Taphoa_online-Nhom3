<?php
$base = $base ?? ((str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/pages/') || str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/')) ? '../' : '');
require_once __DIR__ . '/flash-popup.php';
$hdUser = current_user();
?>
<header class="site-header">
    <div class="top-bar">
        <div class="container top-bar-flex">
            <span><i class="fa-solid fa-phone"></i> Hotline: 1900 6868</span>
            <span>Hệ thống Cửa Hàng Tạp Hóa Online</span>
        </div>
    </div>

    <div class="main-header">
        <div class="container header-flex">
            <a href="<?= $base ?>index.php" class="logo">
                <div class="logo-icon-wrap"><i class="fa-solid fa-cart-shopping"></i></div>
                <div class="logo-text">
                    <h2>Tạp Hóa Online</h2>
                    <span>Tiện lợi - Tươi ngon mỗi ngày</span>
                </div>
            </a>

            <div class="search-box">
                <form action="<?= $base ?>pages/sanpham.php" method="GET">
                    <input type="text" name="q" placeholder="Tìm kiếm rau củ, đồ uống, gia vị..."
                        value="<?= isset($_GET['q']) ? e($_GET['q']) : '' ?>">
                    <button type="submit" aria-label="Tìm kiếm"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>

            <div class="header-actions">
                <?php if ($hdUser): ?>
                    <a href="<?= $base ?>pages/donhang.php" class="action-item">👤 <span><?= e($hdUser['full_name']) ?></span></a>
                    <a href="<?= $base ?>actions/auth.php?action=logout" class="action-item">Đăng xuất</a>
                <?php else: ?>
                    <a href="<?= $base ?>pages/login.php" class="action-item">👤 <span>Tài khoản</span></a>
                <?php endif; ?>
                <a href="<?= $base ?>pages/cart.php" class="action-item">🛍 <span>Giỏ hàng<?= !empty($_SESSION['cart']) ? ' (' . count($_SESSION['cart']) . ')' : '' ?></span></a>
            </div>
        </div>
    </div>

    <nav class="main-nav">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="<?= $base ?>index.php">Trang chủ</a></li>
                <li><a href="<?= $base ?>pages/sanpham.php">Sản phẩm</a></li>
                <li><a href="<?= $base ?>pages/cart.php">Giỏ hàng &amp; Thanh toán</a></li>
                <?php if ($hdUser): ?><li><a href="<?= $base ?>pages/donhang.php">Đơn hàng của tôi</a></li><?php endif; ?>
                <?php if (is_admin()): ?><li><a href="<?= $base ?>admin/index.php">Quản trị</a></li><?php endif; ?>
            </ul>
        </div>
    </nav>
</header>
