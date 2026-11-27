<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login('../pages/cart.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('../pages/cart.php');

$items = $_SESSION['cart'] ?? [];
if (!$items) {
    flash('error', 'Giỏ hàng đang trống.');
    redirect('../pages/cart.php');
}

$u       = current_user();
$name    = trim($_POST['customer_name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$note    = trim($_POST['note'] ?? '');
$email   = trim($_POST['email'] ?? '');
if ($email === '') $email = $u['email'] ?? '';   // không nhập email thì dùng email tài khoản

$payment = $_POST['payment'] ?? 'cod';
if (!in_array($payment, ['cod', 'banking'], true)) $payment = 'cod';

if ($name === '' || $phone === '' || $address === '') {
    flash('error', 'Vui lòng nhập đầy đủ họ tên, số điện thoại và địa chỉ giao hàng.');
    redirect('../pages/cart.php');
}
if (!preg_match('/^[0-9+\s.\-]{9,15}$/', $phone)) {
    flash('error', 'Số điện thoại không hợp lệ.');
    redirect('../pages/cart.php');
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Email không hợp lệ.');
    redirect('../pages/cart.php');
}
$pdo = db();
$pdo->beginTransaction();
try {
    $sel = $pdo->prepare('SELECT TenSP, Gia, TonKho FROM san_pham WHERE IdSP = ? FOR UPDATE');
    $lines = [];
    $subtotal = 0.0;
    foreach ($items as $item) {
        $sel->execute([(int)$item['id']]);
        $p = $sel->fetch();
        $qty = (int)$item['quantity'];
        if (!$p) throw new RuntimeException('Sản phẩm "' . $item['name'] . '" hiện không còn bán.');
        if ((int)$p['TonKho'] < $qty) {
            throw new RuntimeException('Sản phẩm "' . trim($p['TenSP']) . '" không đủ hàng trong kho (còn ' . (int)$p['TonKho'] . ').');
        }
        $price = (float)$p['Gia'];
        $subtotal += $price * $qty;
        $lines[] = ['id' => (int)$item['id'], 'qty' => $qty, 'price' => $price];
    }
    $total = $subtotal + SHIPPING_FEE;

    $stmt = $pdo->prepare(
        'INSERT INTO hoa_don (IdUser, NgayLap, HoTen, DiaChi, SDT, Email, GhiChu, PhuongThucTT, TongTien)
         VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$u['id'], $name, $address, $phone, $email, $note, $payment, $total]);
    $orderId = (int)$pdo->lastInsertId();

    $addLine  = $pdo->prepare('INSERT INTO chi_tiet_hoa_don (IdHD, IdSP, SoLuong, Gia) VALUES (?,?,?,?)');
    $cutStock = $pdo->prepare('UPDATE san_pham SET TonKho = TonKho - ? WHERE IdSP = ? AND TonKho >= ?');
    foreach ($lines as $l) {
        $cutStock->execute([$l['qty'], $l['id'], $l['qty']]);
        if ($cutStock->rowCount() === 0) throw new RuntimeException('Không đủ hàng trong kho, vui lòng thử lại.');
        $addLine->execute([$orderId, $l['id'], $l['qty'], $l['price']]);
    }

    $pdo->commit();
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', $e->getMessage());
    redirect('../pages/cart.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Đặt hàng thất bại, vui lòng thử lại.');
    redirect('../pages/cart.php');
}
unset($_SESSION['cart']);
flash('success', 'Đặt hàng thành công! Mã đơn #' . $orderId . '. Cảm ơn bạn đã mua hàng.');
redirect('../pages/donhang.php');
