Cineverse

Website xem và quản lý thông tin phim, xây dựng bằng PHP và MySQL.

Tính năng

- Xem danh sách phim, tìm kiếm và lọc theo thể loại
- Xem chi tiết phim (nội dung, diễn viên, đánh giá)
- Đăng ký / đăng nhập tài khoản
- Trang quản trị để thêm, sửa, xóa phim

Công nghệ sử dụng

- PHP
- MySQL
- HTML, CSS, JavaScript
- XAMPP (Apache + MySQL)

Cài đặt và chạy

1. Cài [XAMPP](https://www.apachefriends.org/) và bật **Apache** và **MySQL**.
2. Clone dự án vào thư mục `htdocs`:
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/ten-cua-ban/Cineverse.git
   ```
3. Mở `http://localhost/phpmyadmin`, tạo database tên `cineverse`, rồi import file `database.sql` (nếu có).
4. Chỉnh thông tin kết nối database trong file cấu hình (ví dụ `config.php`).
5. Truy cập `http://localhost/Cineverse` để chạy website.