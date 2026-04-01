# Hệ thống đăng nhập PHP + MySQL

Dự án này được xây dựng theo đúng yêu cầu đề bài:

- Tạo cơ sở dữ liệu MySQL với bảng `users`
- Kết nối PHP với MySQL
- Tạo trang **Đăng Nhập**
- Form đăng nhập có trường `username` và `password`
- Sử dụng phương thức `POST` để xử lý dữ liệu
- Kiểm tra tài khoản trong cơ sở dữ liệu
- Đăng nhập thành công sẽ chuyển tới `dashboard.php`
- Đăng nhập thất bại sẽ hiển thị thông báo lỗi
- Bảo mật mật khẩu bằng `password_hash()` và `password_verify()`
- Có trang đăng ký tài khoản mới
- Giao diện được thiết kế bằng CSS

## 1. Cấu trúc thư mục

```text
php-mysql-auth-system/
├── assets/
│   └── style.css
├── config/
│   └── database.php
├── database/
│   └── database.sql
├── includes/
│   └── functions.php
├── screenshots/
│   ├── dashboard-success.png
│   ├── login-failed.png
│   ├── login-page.png
│   └── register-page.png
├── dashboard.php
├── index.php
├── login.php
├── logout.php
├── process_login.php
├── process_register.php
├── register.php
└── README.md
```

## 2. Cách chạy trên XAMPP / Laragon / WAMP

### Bước 1: Chép project vào thư mục web server
Ví dụ với XAMPP:
- Chép thư mục `php-mysql-auth-system` vào `htdocs`

### Bước 2: Tạo cơ sở dữ liệu
- Mở **phpMyAdmin**
- Import file `database/database.sql`

### Bước 3: Kiểm tra cấu hình kết nối
Mở file `config/database.php` và chỉnh lại nếu máy bạn dùng thông tin khác:

```php
$host = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'user_auth_db';
```

### Bước 4: Chạy project
Truy cập:

```text
http://localhost/php-mysql-auth-system/
```

## 3. Tài khoản mẫu

Sau khi import SQL, bạn có thể dùng tài khoản mẫu:

- **Username:** `admin`
- **Password:** `123456`

## 4. File quan trọng để nộp bài

- `database/database.sql`: file tạo database và bảng `users`
- `login.php`: giao diện đăng nhập
- `register.php`: giao diện đăng ký
- `process_login.php`: xử lý đăng nhập bằng `POST`
- `process_register.php`: xử lý đăng ký
- `dashboard.php`: trang chuyển hướng sau khi đăng nhập thành công
- `assets/style.css`: CSS giao diện

## 5. Ảnh chụp màn hình

### Trang đăng ký
![Trang đăng ký](screenshots/register-page.png)

### Trang đăng nhập
![Trang đăng nhập](screenshots/login-page.png)

### Đăng nhập thất bại
![Đăng nhập thất bại](screenshots/login-failed.png)

### Đăng nhập thành công
![Đăng nhập thành công](screenshots/dashboard-success.png)

## 6. Upload lên GitHub

1. Tạo repository mới trên GitHub
2. Upload toàn bộ thư mục project này
3. Sau khi upload xong, repo của bạn sẽ có đầy đủ mã nguồn và ảnh chụp màn hình
4. Bạn chỉ cần lấy link repository đó để nộp

> Ghi chú: Trong môi trường này mình không thể tạo repo GitHub trực tiếp thay bạn, nhưng project đã được chuẩn bị sẵn để bạn chỉ việc upload.
