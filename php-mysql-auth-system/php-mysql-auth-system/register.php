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
    <title>Đăng Ký</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="auth-layout">
        <section class="auth-card">
            <div class="brand-badge">RG</div>
            <p class="eyebrow">Tạo tài khoản mới</p>
            <h1>Đăng Ký</h1>
            <p class="subtext">Thông tin đăng ký sẽ được lưu trực tiếp vào cơ sở dữ liệu MySQL.</p>

            <?php if ($flash): ?>
                <div class="alert <?php echo e($flash['type']); ?>">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>

            <form action="process_register.php" method="POST" class="auth-form">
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
                    placeholder="Tối thiểu 6 ký tự"
                    required
                >

                <button type="submit">Tạo tài khoản</button>
            </form>

            <p class="switch-link">
                Đã có tài khoản?
                <a href="login.php">Quay lại đăng nhập</a>
            </p>
        </section>
    </main>
</body>
</html>
