<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id     = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$pdo = db();
$goTo = '../pages/cart.php';

if ($action === 'add') {
    $stmt = $pdo->prepare('SELECT IdSP, TenSP, Gia, HinhAnh, TonKho FROM san_pham WHERE IdSP = ?');
    $stmt->execute([$id]);
    $p = $stmt->fetch();

    if (!$p || (int)$p['TonKho'] <= 0) {
        flash('error', 'Sản phẩm không tồn tại hoặc đã hết hàng.');
    } else {
        $stock   = (int)$p['TonKho'];
        $qty     = max(1, (int)($_POST['quantity'] ?? 1));
        $current = (int)($_SESSION['cart'][$id]['quantity'] ?? 0);
        $newQty  = min($current + $qty, $stock);

        $_SESSION['cart'][$id] = [
            'id'       => (int)$p['IdSP'],
            'name'     => $p['TenSP'],
            'price'    => (float)$p['Gia'],
            'image'    => $p['HinhAnh'],
            'quantity' => $newQty,
        ];

        if ($current + $qty > $stock) {
            flash('success', 'Đã thêm vào giỏ hàng (số lượng tối đa theo tồn kho: ' . $stock . ').');
        } else {
            flash('success', 'Đã thêm sản phẩm vào giỏ hàng.');
        }
        // Quay lại trang đang xem (nếu hợp lệ), mặc định sang giỏ hàng
        $goTo = safe_back($_POST['redirect'] ?? '', $goTo);
    }
}

if ($action === 'update') {
    $stmt = $pdo->prepare('SELECT TonKho FROM san_pham WHERE IdSP = ?');
    foreach (($_POST['quantities'] ?? []) as $productId => $quantity) {
        $productId = (int)$productId;
        if (!isset($_SESSION['cart'][$productId])) continue;

        $stmt->execute([$productId]);
        $stock = (int)$stmt->fetchColumn();

        $qty = max(1, (int)$quantity);
        if ($stock > 0) $qty = min($qty, $stock);
        $_SESSION['cart'][$productId]['quantity'] = $qty;
    }
}
if ($action === 'remove') {
    unset($_SESSION['cart'][$id]);
    flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
}

redirect($goTo);
