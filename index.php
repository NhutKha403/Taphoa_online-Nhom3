<?php
require_once __DIR__ . '/includes/bootstrap.php';
$base = '';
$products = db()->query('SELECT IdSP, TenSP, Gia, HinhAnh FROM san_pham ORDER BY IdSP DESC LIMIT 8')->fetchAll();
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tạp Hóa Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style-index.css">
</head>

<body>
    <?php require __DIR__ . '/includes/site-header.php'; ?>

    <main class="container page-layout">
        <?php require __DIR__ . '/includes/sidebar.php'; ?>

        <section class="content-area">
            <div class="main-banner">
                <h2>Tạp Hóa Gần Bạn - Giao Hàng Siêu Tốc</h2>
                <p>Thực phẩm tươi sạch mỗi ngày, giá cả bình ổn.</p>
            </div>
            <h3>Sản phẩm nổi bật</h3>
            <div class="product-grid-demo">
                <?php foreach ($products as $p): ?>
                    <article class="product-item">
                        <a href="pages/chitietsanpham.php?id=<?= (int)$p['IdSP'] ?>">
                            <img src="<?= e(img_url($p['HinhAnh'], $base)) ?>" alt="<?= e($p['TenSP']) ?>">
                        </a>
                        <h4><?= e(trim($p['TenSP'])) ?></h4>
                        <p class="price-current"><?= money($p['Gia']) ?></p>
                        <br />
                        <a style="text-decoration:none" class="btn-add" href="pages/chitietsanpham.php?id=<?= (int)$p['IdSP'] ?>">Xem sản phẩm</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/includes/site-footer.php'; ?>
</body>

</html>
