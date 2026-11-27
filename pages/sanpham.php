<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$base = '../';

// Nhận cả ?category= (chuẩn mới) lẫn ?maloai= (link cũ của trang chi tiết)
$categoryId = (int)($_GET['category'] ?? $_GET['maloai'] ?? 0);
$keyword    = trim((string)($_GET['q'] ?? ''));
$page       = max(1, (int)($_GET['page'] ?? 1));
$perPage    = 12;

$categoryName = 'Tất cả sản phẩm';
if ($categoryId) {
    $st = db()->prepare('SELECT TenLoai FROM loai_san_pham WHERE MaLoai = ?');
    $st->execute([$categoryId]);
    $categoryName = trim((string)($st->fetchColumn() ?: 'Danh mục không tồn tại'));
}
if ($keyword !== '') $categoryName = 'Kết quả tìm kiếm: "' . $keyword . '"';

$where = []; $params = [];
if ($categoryId) { $where[] = 'MaLoai = ?'; $params[] = $categoryId; }
if ($keyword !== '') { $where[] = 'TenSP LIKE ?'; $params[] = '%' . $keyword . '%'; }
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$st = db()->prepare('SELECT COUNT(*) FROM san_pham' . $whereSql);
$st->execute($params);
$totalPages = max(1, (int)ceil($st->fetchColumn() / $perPage));
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$st = db()->prepare('SELECT IdSP, TenSP, Gia, HinhAnh, TonKho FROM san_pham' . $whereSql .
    ' ORDER BY IdSP LIMIT ' . $perPage . ' OFFSET ' . $offset);
$st->execute($params);
$products = $st->fetchAll();

function pageUrl(int $page, int $categoryId, string $keyword): string
{
    $q = ['page' => $page];
    if ($categoryId) $q['category'] = $categoryId;
    if ($keyword !== '') $q['q'] = $keyword;
    return 'sanpham.php?' . http_build_query($q);
}

// Địa chỉ để quay lại sau khi thêm vào giỏ (tính từ thư mục actions/)
$backUrl = '../pages/sanpham.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
$activeCategory = $categoryId;
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sản phẩm - Tạp Hóa Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-index.css">
    <link rel="stylesheet" href="../assets/css/extra.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/site-header.php'; ?>

    <main class="container page-layout">
        <?php require __DIR__ . '/../includes/sidebar.php'; ?>

        <section class="content-area">
            <div class="content">
                <h2><?= e($categoryName) ?></h2>

                <div class="product-grid">
                    <?php if ($products): ?>
                        <?php foreach ($products as $p):
                            $link = 'chitietsanpham.php?id=' . (int)$p['IdSP'];
                        ?>
                            <div class="product-card">
                                <a href="<?= $link ?>">
                                    <img src="<?= e(img_url($p['HinhAnh'], $base)) ?>" alt="<?= e($p['TenSP']) ?>">
                                </a>
                                <div class="product-name"><a href="<?= $link ?>"><?= e(trim($p['TenSP'])) ?></a></div>
                                <div class="product-price"><?= number_format((float)$p['Gia'], 0, ',', '.') ?>đ</div>
                                <?php if ((int)$p['TonKho'] > 0): ?>
                                    <form method="post" action="../actions/cart.php" class="add-form">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?= (int)$p['IdSP'] ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="redirect" value="<?= e($backUrl) ?>">
                                        <button type="submit" class="btn-add">Thêm vào giỏ</button>
                                    </form>
                                <?php else: ?>
                                    <p class="out-of-stock">Hết hàng</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Chưa có sản phẩm nào phù hợp.</p>
                    <?php endif; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?= e(pageUrl($page - 1, $categoryId, $keyword)) ?>">&lt;</a>
                        <?php else: ?>
                            <a href="#" class="disabled">&lt;</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= e(pageUrl($i, $categoryId, $keyword)) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="<?= e(pageUrl($page + 1, $categoryId, $keyword)) ?>">&gt;</a>
                        <?php else: ?>
                            <a href="#" class="disabled">&gt;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../includes/site-footer.php'; ?>
</body>
</html>
