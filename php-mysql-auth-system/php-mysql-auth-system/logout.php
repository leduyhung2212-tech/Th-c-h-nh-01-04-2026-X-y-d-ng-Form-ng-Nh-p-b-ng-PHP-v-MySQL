<?php
require_once __DIR__ . '/includes/functions.php';

session_unset();
session_destroy();

session_start();
set_flash('success', 'Bạn đã đăng xuất khỏi hệ thống.');

redirect('login.php');
?>
