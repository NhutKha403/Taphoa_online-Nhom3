<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$base = '../';

$filter = $_GET['status'] ?? '';
$statuses = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];

$sql = 'SELECT hd.*, u.Email AS userEmail FROM hoa_don hd LEFT JOIN users u ON u.IdUser = hd.IdUser';
$params = [];
if (in_array($filter, $statuses, true)) { $sql .= ' WHERE hd.TrangThai = ?'; $params[] = $filter; }
$st = db()->prepare($sql . ' ORDER BY hd.IdHD DESC');
$st->execute($params);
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
    <title>Quản lý đơn hàng - Tạp Hóa Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-index.css">
    <link rel="stylesheet" href="../assets/css/style-admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/site-header.php'; ?>
    <main class="container admin-main">
        <h2>Quản lý đơn hàng</h2>
        <?php require __DIR__ . '/../includes/admin-nav.php'; ?>

        <form method="get" class="filter-bar">
            <label>Lọc theo trạng thái:
                <select name="status" onchange="this.form.submit()">
                    <option value="">Tất cả</option>
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= $s ?>" <?= $filter === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>

        <?php if (!$orders): ?><p>Chưa có đơn hàng nào.</p><?php endif; ?>

        <?php foreach ($orders as $o): ?>
            <div class="order-card">
                <div class="order-head">
                    <strong>Đơn #<?= (int)$o['IdHD'] ?></strong>
                    <span><?= e(date('d/m/Y H:i', strtotime($o['NgayLap']))) ?></span>
                    <span class="badge st-<?= e($o['TrangThai']) ?>"><?= e(status_label($o['TrangThai'])) ?></span>
                    <strong class="push-right"><?= money($o['TongTien']) ?></strong>
                </div>
                <p class="order-meta">
                    <?= e($o['HoTen']) ?> - <?= e($o['SDT']) ?><?= $o['Email'] !== '' ? ' - ' . e($o['Email']) : '' ?><br>
                    <?= e($o['DiaChi']) ?><br>
                    Thanh toán: <?= e(payment_label($o['PhuongThucTT'])) ?>
                    <?php if (trim((string)$o['GhiChu']) !== ''): ?><br>Ghi chú: <?= e($o['GhiChu']) ?><?php endif; ?>
                </p>
                <details>
                    <summary>Chi tiết sản phẩm</summary>
                    <table class="tbl">
                        <?php foreach ($lines[$o['IdHD']] ?? [] as $l): ?>
                            <tr>
                                <td><?= e(trim($l['TenSP'])) ?></td>
                                <td>x<?= (int)$l['SoLuong'] ?></td>
                                <td class="r"><?= money($l['Gia'] * $l['SoLuong']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </details>
                <form method="post" action="../actions/order_admin.php" class="status-form">
                    <input type="hidden" name="id" value="<?= (int)$o['IdHD'] ?>">
                    <select name="status">
                        <?php foreach ($statuses as $s): ?>
                            <option value="<?= $s ?>" <?= $o['TrangThai'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="abtn">Cập nhật trạng thái</button>
                </form>
            </div>
        <?php endforeach; ?>
    </main>
    <?php require __DIR__ . '/../includes/site-footer.php'; ?>
</body>
</html>