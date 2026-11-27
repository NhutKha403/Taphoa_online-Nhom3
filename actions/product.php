<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('../admin/products.php');

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);

if ($action === 'delete') {
    try {
        db()->prepare('DELETE FROM san_pham WHERE IdSP = ?')->execute([$id]);
        flash('success', 'Đã xóa sản phẩm.');
    } catch (PDOException $e) {
        flash('error', 'Không thể xóa: sản phẩm này đã có trong đơn hàng. Hãy đặt tồn kho về 0 thay vì xóa.');
    }
    redirect('../admin/products.php');
}

if ($action === 'save') {
    $ten    = trim($_POST['ten'] ?? '');
    $maloai = (int)($_POST['maloai'] ?? 0);
    $gia    = (float)($_POST['gia'] ?? -1);
    $tonkho = (int)($_POST['tonkho'] ?? -1);
    $mota   = trim($_POST['mota'] ?? '');
    $hinh   = trim($_POST['hinhanh'] ?? '');
    $back   = '../admin/products.php' . ($id ? '?edit=' . $id : '');

    $chk = db()->prepare('SELECT COUNT(*) FROM loai_san_pham WHERE MaLoai = ?');
    $chk->execute([$maloai]);
    if ($ten === '' || $gia < 0 || $tonkho < 0 || !$chk->fetchColumn()) {
        flash('error', 'Dữ liệu không hợp lệ: kiểm tra tên, danh mục, giá và tồn kho.');
        redirect($back);
    }

    // Ảnh tải lên (nếu có) sẽ thay cho tên file nhập tay
    if (isset($_FILES['anh_file']) && $_FILES['anh_file']['error'] === UPLOAD_ERR_OK) {
        $f   = $_FILES['anh_file'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) || $f['size'] > 3 * 1024 * 1024
            || @getimagesize($f['tmp_name']) === false) {
            flash('error', 'Ảnh không hợp lệ (chỉ nhận jpg, png, webp, gif, tối đa 3MB).');
            redirect($back);
        }
        $dir = __DIR__ . '/../assets/images';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $hinh = bin2hex(random_bytes(4)) . '-' . substr(preg_replace('/[^a-z0-9]+/i', '-', pathinfo($f['name'], PATHINFO_FILENAME)), 0, 40) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $hinh)) {
            flash('error', 'Không lưu được ảnh, kiểm tra quyền ghi thư mục assets/images.');
            redirect($back);
        }
    }
    // Chỉ lưu tên file, không cho phép chứa đường dẫn
    if (!preg_match('#^https?://#i', $hinh)) $hinh = basename($hinh);
    $hinh = substr($hinh, 0, 100);

    if ($id) {
        $st = db()->prepare('UPDATE san_pham SET TenSP=?, MaLoai=?, HinhAnh=?, Gia=?, ThongTinSP=?, TonKho=? WHERE IdSP=?');
        $st->execute([$ten, $maloai, $hinh, $gia, $mota, $tonkho, $id]);
        flash('success', 'Đã cập nhật sản phẩm.');
    } else {
        $st = db()->prepare('INSERT INTO san_pham (TenSP, MaLoai, HinhAnh, Gia, ThongTinSP, TonKho) VALUES (?,?,?,?,?,?)');
        $st->execute([$ten, $maloai, $hinh, $gia, $mota, $tonkho]);
        flash('success', 'Đã thêm sản phẩm mới.');
    }
}

redirect('../admin/products.php');
