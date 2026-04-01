<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

set_old(['username' => $username]);

if ($username === '' || $password === '') {
    set_flash('error', 'Vui lòng nhập đầy đủ tên người dùng và mật khẩu.');
    redirect('login.php');
}

$query = $conn->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
$query->bind_param('s', $username);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        clear_old();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        set_flash('success', 'Đăng nhập thành công!');
        $query->close();
        $conn->close();
        redirect('dashboard.php');
    }
}

$query->close();
$conn->close();

set_flash('error', 'Đăng nhập thất bại!');
redirect('login.php');
?>
