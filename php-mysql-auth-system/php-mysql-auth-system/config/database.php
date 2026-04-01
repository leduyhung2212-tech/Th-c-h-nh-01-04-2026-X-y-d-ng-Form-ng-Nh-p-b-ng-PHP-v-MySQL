<?php
$host = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'user_auth_db';

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

if ($conn->connect_error) {
    die('Kết nối cơ sở dữ liệu thất bại: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
?>
