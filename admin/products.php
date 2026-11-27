<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$base = '../';
$cats = db()->query('SELECT MaLoai, TenLoai FROM loai_san_pham ORDER BY MaLoai')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $st = db()->prepare('SELECT * FROM san_pham WHERE IdSP = ?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}

$products = db()->query('SELECT sp.*, l.TenLoai FROM san_pham sp
                         JOIN loai_san_pham l ON l.MaLoai = sp.MaLoai ORDER BY sp.IdSP DESC')->fetchAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quản lý sản phẩm - Tạp Hóa Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-index.css">
    <link rel="stylesheet" href="../assets/css/style-admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/site-header.php'; ?>
    <main class="container admin-main">
        <h2>Quản lý sản phẩm</h2>
        <?php require __DIR__ . '/../includes/admin-nav.php'; ?>

        <form method="post" action="../actions/product.php" enctype="multipart/form-data" class="admin-form">
            <h3><?= $edit ? 'Sửa sản phẩm #' . (int)$edit['IdSP'] : 'Thêm sản phẩm mới' ?></h3>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($edit['IdSP'] ?? 0) ?>">

            <label>Tên sản phẩm *
                <input type="text" name="ten" required maxlength="255" value="<?= e(trim($edit['TenSP'] ?? '')) ?>">
            </label>
            <div class="grid3">
                <label>Danh mục *
                    <select name="maloai" required>
                        <?php foreach ($cats as $c): ?>
                            <option value="<?= (int)$c['MaLoai'] ?>" <?= (int)($edit['MaLoai'] ?? 0) === (int)$c['MaLoai'] ? 'selected' : '' ?>>
                                <?= e(trim($c['TenLoai'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Giá (đ) *
                    <input type="number" name="gia" min="0" step="100" required value="<?= e(isset($edit) ? (int)$edit['Gia'] : '') ?>">
                </label>
                <label>Tồn kho *
                    <input type="number" name="tonkho" min="0" required value="<?= e($edit['TonKho'] ?? 100) ?>">
                </label>
            </div>
            <div class="grid2">
                <label>Tên file ảnh (trong assets/images)
                    <input type="text" name="hinhanh" maxlength="100" value="<?= e($edit['HinhAnh'] ?? '') ?>" placeholder="vd: ca-chua.jpg">
                </label>
                <label>Hoặc tải ảnh mới lên
                    <input type="file" name="anh_file" accept="image/jpeg,image/png,image/webp,image/gif">
                </label>
            </div>
            <?php if (!empty($edit['HinhAnh'])): ?>
                <img src="<?= e(img_url($edit['HinhAnh'], $base)) ?>" alt="" class="thumb-lg">
            <?php endif; ?>
            <label>Mô tả
                <textarea name="mota" rows="4"><?= e(trim($edit['ThongTinSP'] ?? '')) ?></textarea>
            </label>
            <div>
                <button type="submit" class="abtn"><?= $edit ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?></button>
                <?php if ($edit): ?><a href="products.php" class="abtn gray">Hủy sửa</a><?php endif; ?>
            </div>
        </form>

        <h3>Danh sách sản phẩm (<?= count($products) ?>)</h3>
        <table class="tbl">
            <tr><th>Mã</th><th>Ảnh</th><th>Tên</th><th>Danh mục</th><th>Giá</th><th>Tồn</th><th></th></tr>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= (int)$p['IdSP'] ?></td>
                    <td><img src="<?= e(img_url($p['HinhAnh'], $base)) ?>" alt="" class="thumb"></td>
                    <td><?= e(trim($p['TenSP'])) ?></td>
                    <td><?= e(trim($p['TenLoai'])) ?></td>
                    <td class="r"><?= money($p['Gia']) ?></td>
                    <td><?= (int)$p['TonKho'] ?></td>
                    <td class="nowrap">
                        <a href="products.php?edit=<?= (int)$p['IdSP'] ?>">Sửa</a>
                        <form method="post" action="../actions/product.php" style="display:inline"
                              onsubmit="return confirm('Xóa sản phẩm này?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$p['IdSP'] ?>">
                            <button type="submit" class="linkbtn">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </main>
    <?php require __DIR__ . '/../includes/site-footer.php'; ?>
</body>
</html>