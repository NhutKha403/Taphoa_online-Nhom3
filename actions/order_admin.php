<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id && in_array($status, ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'], true)) {
    db()->prepare('UPDATE hoa_don SET TrangThai = ? WHERE IdHD = ?')->execute([$status, $id]);
    flash('success', 'Đã cập nhật trạng thái đơn hàng #' . $id . '.');
}

redirect('../admin/orders.php');
