<?php
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="auth-layout">
        <section class="auth-card">
            <div class="brand-badge">LG</div>
            <p class="eyebrow">PHP + MySQL</p>
            <h1>Đăng Nhập</h1>
            <p class="subtext">Nhập tên người dùng và mật khẩu để truy cập hệ thống.</p>

            <?php if ($flash): ?>
                <div class="alert <?php echo e($flash['type']); ?>">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>

            <form action="process_login.php" method="POST" class="auth-form">
                <label for="username">Tên người dùng</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Ví dụ: nguyenvana"
                    value="<?php echo old('username'); ?>"
                    required
                >

                <label for="password">Mật khẩu</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Nhập mật khẩu"
                    required
                >

                <button type="submit">Đăng nhập</button>
            </form>

            <p class="switch-link">
                Chưa có tài khoản?
                <a href="register.php">Đăng ký ngay</a>
            </p>
        </section>
    </main>
</body>
</html>
