<?php $cur = basename($_SERVER['SCRIPT_NAME']); ?>
<nav class="admin-nav">
    <a href="index.php" class="<?= $cur === 'index.php' ? 'on' : '' ?>">Tổng quan</a>
    <a href="products.php" class="<?= $cur === 'products.php' ? 'on' : '' ?>">Sản phẩm</a>
    <a href="categories.php" class="<?= $cur === 'categories.php' ? 'on' : '' ?>">Danh mục</a>
    <a href="orders.php" class="<?= $cur === 'orders.php' ? 'on' : '' ?>">Đơn hàng</a>
</nav>
