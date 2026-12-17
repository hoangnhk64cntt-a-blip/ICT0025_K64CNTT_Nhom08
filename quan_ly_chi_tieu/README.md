# BAITAPLONGIUAKY

Website PHP + MySQL theo kiến trúc MVC đơn giản, giao diện desktop-first lấy cảm hứng từ ảnh MoneyCare bạn cung cấp.

## Công nghệ
- PHP 8.1+ (PDO, prepared statements)
- MySQL 5.7+/8.0
- HTML, CSS, JavaScript, Chart.js

## Cài đặt bằng XAMPP
1. Giải nén thư mục `quan_ly_chi_tieu` vào `C:\xampp\htdocs\`.
2. Mở XAMPP, bật Apache và MySQL.
3. Vào `http://localhost/phpmyadmin`, chọn Import và nhập file `database/schema.sql`.
4. Kiểm tra `config/config.php`: host `127.0.0.1`, port `3306`, database `quan_ly_chi_tieu`, user `root`, password mặc định để trống. Nếu MySQL dùng cổng 3307 thì sửa port thành `3307`.
5. Mở `http://localhost/quan_ly_chi_tieu/` và đăng ký tài khoản.

## Tạo tài khoản quản trị
Sau khi đăng ký tài khoản đầu tiên, chạy câu SQL sau trong phpMyAdmin (thay `ten_dang_nhap` bằng username của bạn):

```sql
UPDATE users SET role='admin' WHERE username='ten_dang_nhap';
```

Đăng xuất và đăng nhập lại để thấy mục Quản trị.

## Chức năng
- Đăng ký, đăng nhập, đăng xuất, hiện/ẩn mật khẩu.
- Mỗi người dùng có ví, danh mục, giao dịch, ngân sách và mục tiêu riêng.
- Thêm, sửa, xóa và lọc giao dịch.
- Quản lý ví, danh mục, ngân sách, mục tiêu tiết kiệm.
- Dashboard và báo cáo theo tháng, biểu đồ, in/lưu PDF qua hộp thoại trình duyệt.
- Hồ sơ cá nhân và đổi mật khẩu có xác minh mật khẩu hiện tại.
- Admin khóa/mở khóa và xóa tài khoản người dùng.

## Cơ chế số dư ví
Số dư ví được cập nhật tự động khi thêm, sửa hoặc xóa giao dịch: thu nhập cộng vào ví, chi tiêu trừ khỏi ví; khi sửa/xóa giao dịch, hệ thống hoàn tác ảnh hưởng cũ trước khi áp dụng thay đổi mới. Nên kiểm thử bằng dữ liệu mẫu trước khi sử dụng dữ liệu thật.
