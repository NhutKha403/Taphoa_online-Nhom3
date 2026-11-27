<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$base = '../';
$pdo = db();
$stat = [
    'Sản phẩm'        => (int)$pdo->query('SELECT COUNT(*) FROM san_pham')->fetchColumn(),
    'Danh mục'        => (int)$pdo->query('SELECT COUNT(*) FROM loai_san_pham')->fetchColumn(),
    'Đơn hàng'        => (int)$pdo->query('SELECT COUNT(*) FROM hoa_don')->fetchColumn(),
    'Đơn chờ xác nhận' => (int)$pdo->query("SELECT COUNT(*) FROM hoa_don WHERE TrangThai = 'pending'")->fetchColumn(),
    'Khách hàng'      => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE VaiTro = 'user'")->fetchColumn(),
];
$revenue = (float)$pdo->query("SELECT COALESCE(SUM(TongTien),0) FROM hoa_don WHERE TrangThai = 'completed'")->fetchColumn();
$lowStock = $pdo->query('SELECT IdSP, TenSP, TonKho FROM san_pham WHERE TonKho <= 10 ORDER BY TonKho LIMIT 10')->fetchAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quản trị - Tạp Hóa Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-index.css">
    <link rel="stylesheet" href="../assets/css/style-admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/site-header.php'; ?>
    <main class="container admin-main">
        <h2>Khu vực quản trị</h2>
        <?php require __DIR__ . '/../includes/admin-nav.php'; ?>

        <div class="stat-grid">
            <?php foreach ($stat as $label => $n): ?>
                <div class="stat-box"><div class="n"><?= $n ?></div><div><?= e($label) ?></div></div>
            <?php endforeach; ?>
            <div class="stat-box"><div class="n"><?= money($revenue) ?></div><div>Doanh thu (đơn hoàn thành)</div></div>
        </div>

        <h3>Sản phẩm sắp hết hàng (tồn kho ≤ 10)</h3>
        <?php if ($lowStock): ?>
            <table class="tbl">
                <tr><th>Mã</th><th>Tên sản phẩm</th><th>Tồn kho</th><th></th></tr>
                <?php foreach ($lowStock as $p): ?>
                    <tr>
                        <td><?= (int)$p['IdSP'] ?></td>
                        <td><?= e(trim($p['TenSP'])) ?></td>
                        <td><?= (int)$p['TonKho'] ?></td>
                        <td><a href="products.php?edit=<?= (int)$p['IdSP'] ?>">Cập nhật</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Tất cả sản phẩm đều còn hàng.</p>
        <?php endif; ?>
    </main>
    <?php require __DIR__ . '/../includes/site-footer.php'; ?>
</body>
</html>