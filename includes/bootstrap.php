<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';
const SHIPPING_FEE = 15000;
function e(mixed $value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8'); }
function money(float|int|string $v): string { return number_format((float)$v, 0, ',', '.') . ' đ'; }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { $u = current_user(); return $u && ($u['role'] ?? '') === 'admin'; }
function require_login(string $back = '../pages/cart.php'): void
{
    if (!current_user()) {
        $_SESSION['after_login'] = $back;
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('../pages/login.php');
    }
}
function require_admin(): void
{
    if (!is_admin()) {
        flash('error', 'Bạn không có quyền truy cập khu vực quản trị.');
        redirect('../index.php');
    }
}
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type' => $type, 'message' => $message]; }
function get_flash(): ?array { $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m; }
function img_url(?string $file, string $base = ''): string
{
    $file = trim((string)$file);
    if ($file === '') return $base . 'assets/images/default.jpg';
    if (preg_match('#^https?://#i', $file)) return $file;
    return $base . 'assets/images/' . $file;
}
function safe_back(?string $url, string $default): string
{
    $url = (string)$url;
    if (preg_match('#^(\.\./)?[A-Za-z0-9_\-/]+\.php(\?[A-Za-z0-9_=&%.\-]*)?$#', $url)) return $url;
    return $default;
}
function status_label(string $s): string
{
    return [
        'pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận', 'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy',
    ][$s] ?? $s;
}
function payment_label(string $p): string
{
    return $p === 'banking' ? 'Chuyển khoản / QR' : 'Thanh toán khi nhận hàng (COD)';
}
