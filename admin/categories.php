<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$base = '../';

$edit = null;
if (isset($_GET['edit'])) {
    $st = db()->prepare('SELECT * FROM loai_san_pham WHERE MaLoai = ?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}
$cats = db()->query('SELECT l.MaLoai, l.TenLoai, COUNT(sp.IdSP) AS soSP
                     FROM loai_san_pham l LEFT JOIN san_pham sp ON sp.MaLoai = l.MaLoai
                     GROUP BY l.MaLoai, l.TenLoai ORDER BY l.MaLoai')->fetchAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quản lý danh mục - Tạp Hóa Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-index.css">
    <link rel="stylesheet" href="../assets/css/style-admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/site-header.php'; ?>
    <main class="container admin-main">
        <h2>Quản lý danh mục</h2>
        <?php require __DIR__ . '/../includes/admin-nav.php'; ?>

        <form method="post" action="../actions/category.php" class="admin-form">
            <h3><?= $edit ? 'Sửa danh mục #' . (int)$edit['MaLoai'] : 'Thêm danh mục mới' ?></h3>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($edit['MaLoai'] ?? 0) ?>">
            <label>Tên danh mục *
                <input type="text" name="ten" required maxlength="255" value="<?= e(trim($edit['TenLoai'] ?? '')) ?>">
            </label>
            <div>
                <button type="submit" class="abtn"><?= $edit ? 'Lưu thay đổi' : 'Thêm danh mục' ?></button>
                <?php if ($edit): ?><a href="categories.php" class="abtn gray">Hủy sửa</a><?php endif; ?>
            </div>
        </form>

        <table class="tbl">
            <tr><th>Mã</th><th>Tên danh mục</th><th>Số sản phẩm</th><th></th></tr>
            <?php foreach ($cats as $c): ?>
                <tr>
                    <td><?= (int)$c['MaLoai'] ?></td>
                    <td><?= e(trim($c['TenLoai'])) ?></td>
                    <td><?= (int)$c['soSP'] ?></td>
                    <td class="nowrap">
                        <a href="categories.php?edit=<?= (int)$c['MaLoai'] ?>">Sửa</a>
                        <form method="post" action="../actions/category.php" style="display:inline"
                              onsubmit="return confirm('Xóa danh mục này?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$c['MaLoai'] ?>">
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