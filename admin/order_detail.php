<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

// 1. Lấy đơn hàng theo id, không có thì quay lại danh sách
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM orders WHERE id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    flash('error', 'Không tìm thấy đơn hàng.');
    redirect('orders.php');
}

// 2. Lấy các sản phẩm trong đơn (bảng order_items)
$stmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
$stmt->execute([$id]);
$lines = $stmt->fetchAll();

// 3. Tính tiền: tạm tính từ các dòng, phí ship = tổng - tạm tính
$subtotal = array_sum(array_map(fn($l) => $l['price'] * $l['quantity'], $lines));
$shipping = max(0, $order['total'] - $subtotal);

$statusLabels = [
    'pending'   => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping'  => 'Đang giao',
    'completed' => 'Hoàn tất',
    'cancelled' => 'Đã hủy',
];
$paymentLabels = [
    'cod'     => 'Thanh toán khi nhận hàng (COD)',
    'banking' => 'Chuyển khoản / Mã QR',
];
$payment = $order['payment_method'] ?? 'cod';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Chi tiết đơn hàng #DH<?= $order['id'] ?></title>
    <link rel="stylesheet" href="../assets/css/style-admin.css">
    <style>
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .detail-card { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .detail-card h3 { margin: 0 0 14px; font-size: 16px; }
        .info-row { display: flex; justify-content: space-between; gap: 16px; padding: 7px 0; border-bottom: 1px dashed #e5e7eb; font-size: 14px; }
        .info-row:last-child { border-bottom: 0; }
        .info-row span:first-child { color: #6b7280; }
        .info-row span:last-child { text-align: right; font-weight: 600; }
        .sum-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 14px; }
        .sum-total { border-top: 2px solid #e5e7eb; margin-top: 6px; padding-top: 10px; font-size: 17px; font-weight: 700; color: #278d46; }
        .status-form { display: flex; gap: 8px; align-items: center; }
        .btn-back { text-decoration: none; background: #e5e7eb; color: #111827; }
        @media (max-width: 800px) { .detail-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <div class="brand">🛡 ADMIN PANEL</div>
        <ul class="menu">
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="products.php">📦 Quản lý sản phẩm</a></li>
            <li><a href="categories.php">☷ Danh mục sản phẩm</a></li>
            <li class="active"><a href="orders.php">🧾 Quản lý đơn hàng</a></li>
            <li><a href="../index.php">← Về trang chủ</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="top-header">
            <h2>Chi tiết đơn hàng #DH<?= $order['id'] ?></h2>
            <a class="btn-action btn-back" href="orders.php">← Quay lại danh sách</a>
        </div>

        <div class="detail-grid">
            <!-- Thông tin người nhận -->
            <div class="detail-card">
                <h3>Thông tin người nhận</h3>
                <div class="info-row"><span>Họ tên</span><span><?= e($order['customer_name']) ?></span></div>
                <div class="info-row"><span>Số điện thoại</span><span><?= e($order['phone']) ?></span></div>
                <div class="info-row"><span>Email</span><span><?= e($order['email'] ?: 'Không có') ?></span></div>
                <div class="info-row"><span>Địa chỉ</span><span><?= e($order['address']) ?></span></div>
                <div class="info-row"><span>Ghi chú</span><span><?= e($order['note'] ?: 'Không có') ?></span></div>
            </div>

            <!-- Thông tin đơn hàng -->
            <div class="detail-card">
                <h3>Thông tin đơn hàng</h3>
                <div class="info-row"><span>Ngày đặt</span><span><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span></div>
                <div class="info-row"><span>Thanh toán</span><span><?= e($paymentLabels[$payment] ?? $payment) ?></span></div>
                <div class="info-row">
                    <span>Trạng thái</span>
                    <span>
                        <form class="status-form" method="post" action="../actions/order_admin.php">
                            <input type="hidden" name="id" value="<?= $order['id'] ?>">
                            <select name="status">
                                <?php foreach ($statusLabels as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= $order['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn-action btn-edit">Lưu</button>
                        </form>
                    </span>
                </div>
            </div>
        </div>

        <!-- Danh sách sản phẩm trong đơn -->
        <div class="table-card">
            <div class="table-header"><h3>Sản phẩm trong đơn (<?= count($lines) ?>)</h3></div>
            <table class="admin-table">
                <thead>
                    <tr><th>#</th><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr>
                </thead>
                <tbody>
                <?php foreach ($lines as $n => $l): ?>
                    <tr>
                        <td><?= $n + 1 ?></td>
                        <td><?= e($l['product_name']) ?></td>
                        <td><?= number_format($l['price'], 0, ',', '.') ?>đ</td>
                        <td><?= (int)$l['quantity'] ?></td>
                        <td><?= number_format($l['price'] * $l['quantity'], 0, ',', '.') ?>đ</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div style="max-width:320px; margin:16px 20px 20px auto;">
                <div class="sum-row"><span>Tạm tính</span><span><?= number_format($subtotal, 0, ',', '.') ?>đ</span></div>
                <div class="sum-row"><span>Phí giao hàng</span><span><?= number_format($shipping, 0, ',', '.') ?>đ</span></div>
                <div class="sum-row sum-total"><span>Tổng cộng</span><span><?= number_format($order['total'], 0, ',', '.') ?>đ</span></div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
