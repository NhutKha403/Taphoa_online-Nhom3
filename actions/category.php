<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('../admin/categories.php');

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);

if ($action === 'save') {
    $ten = trim($_POST['ten'] ?? '');
    if ($ten === '') {
        flash('error', 'Tên danh mục không được để trống.');
    } elseif ($id) {
        db()->prepare('UPDATE loai_san_pham SET TenLoai = ? WHERE MaLoai = ?')->execute([$ten, $id]);
        flash('success', 'Đã cập nhật danh mục.');
    } else {
        db()->prepare('INSERT INTO loai_san_pham (TenLoai) VALUES (?)')->execute([$ten]);
        flash('success', 'Đã thêm danh mục mới.');
    }
}

if ($action === 'delete') {
    try {
        db()->prepare('DELETE FROM loai_san_pham WHERE MaLoai = ?')->execute([$id]);
        flash('success', 'Đã xóa danh mục.');
    } catch (PDOException $e) {
        flash('error', 'Không thể xóa: danh mục vẫn còn sản phẩm. Hãy chuyển hoặc xóa các sản phẩm trước.');
    }
}

redirect('../admin/categories.php');
