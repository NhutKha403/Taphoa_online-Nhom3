<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$base = '../';

$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT sp.*, l.TenLoai FROM san_pham sp
                     JOIN loai_san_pham l ON l.MaLoai = sp.MaLoai WHERE sp.IdSP = ?');
$st->execute([$id]);
$row = $st->fetch() ?: null;

$pageTitle   = ($row ? trim($row['TenSP']) : 'Chi tiết sản phẩm') . ' - Tạp Hóa Online';
$activeCategory = $row ? (int)$row['MaLoai'] : 0;
$backUrl     = '../pages/chitietsanpham.php?id=' . $id;
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-index.css">
    <link rel="stylesheet" href="../assets/css/style-extra.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/site-header.php'; ?>

    <main class="container page-layout">
        <?php require __DIR__ . '/../includes/sidebar.php'; ?>

        <section class="content-area">
            <div class="content">
                <?php if ($row): ?>
                    <div class="detail-box">
                        <div class="detail-image">
                            <img src="<?= e(img_url($row['HinhAnh'], $base)) ?>" alt="<?= e($row['TenSP']) ?>">
                        </div>
                        <div class="detail-info">
                            <h2><?= e(trim($row['TenSP'])) ?></h2>
                            <p class="detail-cat">Danh mục: <?= e(trim($row['TenLoai'])) ?></p>
                            <div class="detail-price"><?= number_format((float)$row['Gia'], 0, ',', '.') ?>đ</div>
                            <div class="detail-desc">
                                <strong>Mô tả sản phẩm:</strong><br>
                                <?= nl2br(e(trim($row['ThongTinSP']))) ?>
                            </div>

                            <?php if ((int)$row['TonKho'] > 0): ?>
                                <form method="post" action="../actions/cart.php" class="detail-form">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?= (int)$row['IdSP'] ?>">
                                    <input type="hidden" name="redirect" value="<?= e($backUrl) ?>">
                                    <label>Số lượng:
                                        <input type="number" name="quantity" value="1" min="1" max="<?= (int)$row['TonKho'] ?>" class="qty-input">
                                    </label>
                                    <div class="btn-group">
                                        <button type="submit" class="btn btn-primary">Thêm vào giỏ hàng</button>
                                        <a href="sanpham.php?category=<?= (int)$row['MaLoai'] ?>" class="btn btn-secondary">&larr; Quay lại danh sách</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <p class="out-of-stock">Sản phẩm tạm hết hàng.</p>
                                <div class="btn-group">
                                    <a href="sanpham.php?category=<?= (int)$row['MaLoai'] ?>" class="btn btn-secondary">&larr; Quay lại danh sách</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <p>Không tìm thấy thông tin sản phẩm!</p>
                    <p><a href="sanpham.php">&larr; Quay lại danh sách sản phẩm</a></p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../includes/site-footer.php'; ?>
</body>
</html>
