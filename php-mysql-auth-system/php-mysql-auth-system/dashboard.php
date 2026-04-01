<?php
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    set_flash('error', 'Vui lòng đăng nhập để tiếp tục.');
    redirect('login.php');
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chính</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="dashboard-layout">
        <section class="dashboard-card">
            <div class="dashboard-topbar">
                <div>
                    <p class="eyebrow">TRANG SAU ĐĂNG NHẬP</p>
                    <h1>Xin chào, <?php echo e($_SESSION['username']); ?>!</h1>
                    <p class="subtext">
                        Bạn đã đăng nhập vào hệ thống thành công. Đây là trang chuyển hướng theo yêu cầu đề bài.
                    </p>
                </div>
                <a href="logout.php" class="logout-btn">Đăng xuất</a>
            </div>

            <?php if ($flash): ?>
                <div class="alert <?php echo e($flash['type']); ?>">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>

            <div class="info-grid">
                <article class="info-box">
                    <h3>Người dùng hiện tại</h3>
                    <p><?php echo e($_SESSION['username']); ?></p>
                </article>
                <article class="info-box">
                    <h3>Trạng thái</h3>
                    <p>Đang hoạt động</p>
                </article>
                <article class="info-box">
                    <h3>Bảo mật</h3>
                    <p>Mật khẩu được lưu bằng hàm băm <code>password_hash()</code>.</p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>
