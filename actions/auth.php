<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function parse_account(string $account): ?array
{
    $account = trim($account);
    if (filter_var($account, FILTER_VALIDATE_EMAIL)) return [strtolower($account), null];
    $phone = preg_replace('/[\s.\-]/', '', $account);
    if (preg_match('/^(\+84|0)\d{9,10}$/', $phone)) return [null, $phone];
    return null;
}

if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['full_name'] ?? '');
    $acc      = parse_account($_POST['account'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || !$acc) {
        flash('error', 'Vui lòng nhập họ tên và số điện thoại / email hợp lệ.');
        redirect('../pages/register.php');
    }
    if (strlen($password) < 6) {
        flash('error', 'Mật khẩu tối thiểu 6 ký tự.');
        redirect('../pages/register.php');
    }
    if ($password !== $confirm) {
        flash('error', 'Mật khẩu xác nhận không khớp.');
        redirect('../pages/register.php');
    }

    try {
        $stmt = db()->prepare('INSERT INTO users (HoTen, Email, SDT, MatKhau) VALUES (?,?,?,?)');
        $stmt->execute([$name, $acc[0], $acc[1], password_hash($password, PASSWORD_DEFAULT)]);
        flash('success', 'Đăng ký tài khoản thành công! Bạn có thể đăng nhập.');
        redirect('../pages/login.php');
    } catch (PDOException $e) {
        flash('error', 'Email / số điện thoại này đã được sử dụng.');
        redirect('../pages/register.php');
    }
}

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $acc = parse_account($_POST['account'] ?? '');
    $user = false;
    if ($acc) {
        $stmt = db()->prepare('SELECT * FROM users WHERE ' . ($acc[0] !== null ? 'Email = ?' : 'SDT = ?'));
        $stmt->execute([$acc[0] ?? $acc[1]]);
        $user = $stmt->fetch();
    }
    if ($user && password_verify($_POST['password'] ?? '', $user['MatKhau'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'        => (int)$user['IdUser'],
            'full_name' => $user['HoTen'],
            'email'     => $user['Email'] ?? '',
            'phone'     => $user['SDT'] ?? '',
            'role'      => $user['VaiTro'],
        ];
        flash('success', 'Đăng nhập thành công!');
        $back = $_SESSION['after_login'] ?? null;
        unset($_SESSION['after_login']);
        if ($user['VaiTro'] === 'admin' && !$back) redirect('../admin/index.php');
        redirect(safe_back($back, '../index.php'));
    }
    flash('error', 'Số điện thoại/email hoặc mật khẩu không chính xác.');
    redirect('../pages/login.php');
}

if ($action === 'logout') {
    session_destroy();
    session_start();
    flash('success', 'Bạn đã đăng xuất thành công.');
    redirect('../index.php');
}

redirect('../index.php');
