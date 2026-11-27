<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$base = '../';
require_login('../pages/donhang.php');
$user = current_user();

$st = db()->prepare('SELECT * FROM hoa_don WHERE IdUser = ? ORDER BY IdHD DESC');
$st->execute([$user['id']]);
$orders = $st->fetchAll();

$lines = [];
if ($orders) {
    $ids = array_column($orders, 'IdHD');
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $st  = db()->prepare("SELECT ct.IdHD, ct.SoLuong, ct.Gia, sp.TenSP
                          FROM chi_tiet_hoa_don ct JOIN san_pham sp ON sp.IdSP = ct.IdSP
                          WHERE ct.IdHD IN ($in)");
    $st->execute($ids);
    foreach ($st->fetchAll() as $l) $lines[$l['IdHD']][] = $l;
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Đơn hàng của tôi - Tạp Hóa Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-index.css">
    <link rel="stylesheet" href="../assets/css/style-donhang.css">
    <link rel="stylesheet" href="../assets/css/extra.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/site-header.php'; ?>

    <main class="container page-layout">
        <?php require __DIR__ . '/../includes/sidebar.php'; ?>

        <section class="content-area">
            <h2>Đơn hàng của tôi</h2>

            <?php if (!$orders): ?>
                <p>Bạn chưa có đơn hàng nào. <a href="sanpham.php">Mua sắm ngay</a></p>
            <?php endif; ?>

            <?php foreach ($orders as $o): ?>
                <div class="order-card">
                    <div class="order-head">
                        <strong>Đơn #<?= (int)$o['IdHD'] ?></strong>
                        <span><?= e(date('d/m/Y H:i', strtotime($o['NgayLap']))) ?></span>
                        <span class="badge st-<?= e($o['TrangThai']) ?>"><?= e(status_label($o['TrangThai'])) ?></span>
                    </div>
                    <table class="tbl">
                        <?php foreach ($lines[$o['IdHD']] ?? [] as $l): ?>
                            <tr>
                                <td><?= e(trim($l['TenSP'])) ?></td>
                                <td>x<?= (int)$l['SoLuong'] ?></td>
                                <td class="r"><?= money($l['Gia'] * $l['SoLuong']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr><td colspan="2">Phí giao hàng</td><td class="r"><?= money(SHIPPING_FEE) ?></td></tr>
                        <tr class="sum"><td colspan="2">Tổng cộng</td><td class="r"><?= money($o['TongTien']) ?></td></tr>
                    </table>
                    <p class="order-meta">
                        Người nhận: <?= e($o['HoTen']) ?> - <?= e($o['SDT']) ?><br>
                        Địa chỉ: <?= e($o['DiaChi']) ?><br>
                        Thanh toán: <?= e(payment_label($o['PhuongThucTT'])) ?>
                        <?php if (trim((string)$o['GhiChu']) !== ''): ?><br>Ghi chú: <?= e($o['GhiChu']) ?><?php endif; ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </section>
    </main>

    <?php require __DIR__ . '/../includes/site-footer.php'; ?>
</body>
</html>
