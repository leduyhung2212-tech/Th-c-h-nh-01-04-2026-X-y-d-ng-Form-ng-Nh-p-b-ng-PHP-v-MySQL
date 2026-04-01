<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('register.php');
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

set_old(['username' => $username]);

if ($username === '' || $password === '') {
    set_flash('error', 'Vui lòng nhập đầy đủ tên người dùng và mật khẩu.');
    redirect('register.php');
}

if (strlen($password) < 6) {
    set_flash('error', 'Mật khẩu phải có ít nhất 6 ký tự.');
    redirect('register.php');
}

$checkQuery = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
$checkQuery->bind_param('s', $username);
$checkQuery->execute();
$checkResult = $checkQuery->get_result();

if ($checkResult->num_rows > 0) {
    $checkQuery->close();
    set_flash('error', 'Tên người dùng đã tồn tại. Vui lòng chọn tên khác.');
    redirect('register.php');
}

$checkQuery->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$insertQuery = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
$insertQuery->bind_param('ss', $username, $hashedPassword);

if ($insertQuery->execute()) {
    clear_old();
    set_flash('success', 'Đăng ký thành công! Mời bạn đăng nhập.');
    $insertQuery->close();
    $conn->close();
    redirect('login.php');
}

$insertQuery->close();
$conn->close();

set_flash('error', 'Đăng ký thất bại. Vui lòng thử lại.');
redirect('register.php');
?>
