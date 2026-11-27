<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$base = '../';
$items    = $_SESSION['cart'] ?? [];
$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
$shipping = $items ? SHIPPING_FEE : 0;
$total    = $subtotal + $shipping;
$user     = current_user();
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Giỏ hàng - Tạp Hóa Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style-cart.css">
</head>

<body>
    <?php require __DIR__ . '/../includes/site-header.php'; ?>

    <main class="container page-layout">

        <?php require __DIR__ . '/../includes/sidebar.php'; ?>

        <section class="content-area">
            <h2 class="section-title"><i class="fa-solid fa-cart-shopping"></i> Giỏ Hàng & Thanh Toán</h2>

            <?php if (!$items): ?>
                <!-- GIỎ HÀNG TRỐNG -->
                <div class="checkout-card empty-cart-box">
                    <div class="empty-cart-icon"><i class="fa-solid fa-basket-shopping"></i></div>
                    <p class="empty-cart-text">Giỏ hàng đang trống.</p>
                    <a href="sanpham.php" class="btn-continue-shopping">
                        <i class="fa-solid fa-arrow-left"></i> Tiếp tục mua hàng
                    </a>
                </div>

            <?php else: ?>
                <div class="checkout-grid">

                    <!-- CỘT TRÁI: THÔNG TIN GIAO HÀNG & THANH TOÁN -->
                    <div class="checkout-card">
                        <h3 class="card-title"><i class="fa-solid fa-user-gear"></i> Thông tin giao hàng</h3>

                        <?php if (!$user): ?>
                            <p style="margin-bottom:12px;color:#b45309">
                                Bạn cần <a href="login.php">đăng nhập</a> hoặc <a href="register.php">đăng ký</a> để đặt hàng.
                            </p>
                        <?php endif; ?>

                        <form id="checkout-form" method="post" action="../actions/order.php">
                            <div class="form-group">
                                <label for="fullname">Họ và tên người nhận *</label>
                                <input type="text" id="fullname" name="customer_name" placeholder="Tên người nhận"
                                    value="<?= e($user['full_name'] ?? '') ?>" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">Số điện thoại *</label>
                                    <input type="tel" id="phone" name="phone" placeholder="Sđt..."
                                        value="<?= e($user['phone'] ?? '') ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" placeholder="Email..."
                                        value="<?= e($user['email'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">Địa chỉ giao hàng tận nơi *</label>
                                <input type="text" id="address" name="address"
                                    placeholder="Số nhà, tên đường, phường/xã, quận/huyện..." required>
                            </div>

                            <div class="form-group">
                                <label for="note">Ghi chú cho shipper</label>
                                <textarea id="note" name="note" rows="2"
                                    placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao..."></textarea>
                            </div>

                            <h3 class="card-title" style="margin-top:20px;">
                                <i class="fa-solid fa-wallet"></i> Phương thức thanh toán
                            </h3>
                            <div class="payment-methods">
                                <label class="payment-option">
                                    <input type="radio" name="payment" value="cod" checked>
                                    <span><i class="fa-solid fa-truck-fast"></i> Thanh toán khi nhận hàng (COD)</span>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment" value="banking">
                                    <span><i class="fa-solid fa-qrcode"></i> Chuyển khoản qua Mã QR / Ngân hàng</span>
                                </label>
                            </div>

                            <button type="submit" class="btn-checkout">
                                <i class="fa-solid fa-paper-plane"></i> ĐẶT HÀNG NGAY
                            </button>
                        </form>
                    </div>

                    <!-- CỘT PHẢI: ĐƠN HÀNG CỦA BẠN -->
                    <div class="checkout-card">
                        <h3 class="card-title"><i class="fa-solid fa-list-check"></i> Đơn hàng của bạn</h3>

                        <form id="cart-form" method="post" action="../actions/cart.php">
                            <input type="hidden" name="action" value="update">

                            <div id="cart-items" class="cart-items-container">
                                <?php foreach ($items as $i): ?>
                                    <div class="cart-item">
                                        <img src="<?= e(img_url($i['image'] ?? '', $base)) ?>" alt="<?= e($i['name']) ?>">

                                        <div class="item-info">
                                            <div class="item-title"><?= e(trim($i['name'])) ?></div>
                                            <div class="item-price"><?= number_format((float)$i['price'], 0, ',', '.') ?> đ</div>

                                            <div class="qty-box">
                                                <button type="button" class="qty-btn" onclick="changeQty(this, -1)">-</button>
                                                <span class="qty-num"><?= (int)$i['quantity'] ?></span>
                                                <input type="hidden" name="quantities[<?= (int)$i['id'] ?>]"
                                                    value="<?= (int)$i['quantity'] ?>">
                                                <button type="button" class="qty-btn" onclick="changeQty(this, 1)">+</button>
                                            </div>
                                        </div>

                                        <a class="btn-delete" title="Xóa khỏi giỏ"
                                            href="../actions/cart.php?action=remove&amp;product_id=<?= (int)$i['id'] ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </form>

                        <div class="order-summary">
                            <div class="summary-line">
                                <span>Tạm tính:</span>
                                <span><?= number_format($subtotal, 0, ',', '.') ?> đ</span>
                            </div>
                            <div class="summary-line">
                                <span>Phí giao hàng:</span>
                                <span><?= number_format($shipping, 0, ',', '.') ?> đ</span>
                            </div>
                            <div class="summary-line total-line">
                                <span>Tổng thanh toán:</span>
                                <span><?= number_format($total, 0, ',', '.') ?> đ</span>
                            </div>
                        </div>
                    </div>

                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php require __DIR__ . '/../includes/site-footer.php'; ?>

    <script>
        // Bấm nút - / + : đổi số lượng rồi gửi form cập nhật giỏ hàng (action=update)
        function changeQty(btn, delta) {
            var box = btn.parentNode;
            var input = box.querySelector('input[type="hidden"]');
            var label = box.querySelector('.qty-num');
            var qty = Math.max(1, (parseInt(input.value, 10) || 1) + delta);
            input.value = qty;
            label.textContent = qty;
            document.getElementById('cart-form').submit();
        }
    </script>
</body>

</html>
