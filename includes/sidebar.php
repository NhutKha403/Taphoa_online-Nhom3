<?php
$base = $base ?? '';
$activeCategory = $activeCategory ?? 0;
$sidebarCats = db()->query('SELECT MaLoai, TenLoai FROM loai_san_pham ORDER BY MaLoai')->fetchAll();
?>
<aside class="sidebar">
    <div class="sidebar-box">
        <h3 class="box-title"><i class="fa-solid fa-list"></i> Danh mục hàng hóa</h3>
        <ul class="cat-list">
            <?php foreach ($sidebarCats as $c): ?>
                <li><a href="<?= $base ?>pages/sanpham.php?category=<?= (int)$c['MaLoai'] ?>"
                       <?= (int)$c['MaLoai'] === (int)$activeCategory ? 'class="active"' : '' ?>><?= e(trim($c['TenLoai'])) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</aside>
