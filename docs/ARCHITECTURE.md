# Kiến trúc hệ thống - invitationCard

## 1. Mô hình kiến trúc

Ứng dụng áp dụng kiến trúc **MVC phân lớp (Layered MVC)** viết bằng PHP 8+ thuần, nạp lớp tự động theo chuẩn **PSR-4** thông qua `src/Core/Autoloader.php` mà không yêu cầu cài đặt gói phụ thuộc ngoài.

```text
HTTP Request
   │
   ▼
public/index.php (Front Controller)
   │
   ▼
src/Core/App.php ──► Nạp cấu hình, kết nối PDO, chạy migration tự động
   │
   ▼
src/Core/Router.php ──► Khớp tuyến đường (Public / API / Admin)
   │
   ▼
src/Controllers/* ──► Xác thực phiên, kiểm tra CSRF & Rate Limit
   │
   ├──► src/Services/* (LunarCalendar, VietQrService, QrSvgGenerator, ImageService, IcsGenerator)
   ├──► src/Models/*   (Truy vấn Prepared Statement qua PDO)
   │
   ▼
src/Core/View.php ──► Kết xuất giao diện (views/*) kèm escape đầu ra
   │
   ▼
src/Core/Response.php ──► Gắn Security Headers và trả về Client
```

## 2. Cấu trúc cơ sở dữ liệu

Hệ thống sử dụng PDO với SQLite 3 (chế độ WAL, bật khóa ngoại `PRAGMA foreign_keys = ON`) làm mặc định và tương thích với MySQL/MariaDB. Các bảng chính gồm:

1. `users`: Tài khoản quản trị, `password_hash`, `session_version` (tăng khi đổi mật khẩu để vô hiệu hóa toàn bộ phiên cũ).
2. `settings`: Bảng khóa - giá trị lưu cấu hình chung, thông tin cặp đôi, giao diện, cấu hình VietQR, bản nháp và bản xuất bản (`published_snapshot`).
3. `tables`: Danh sách bàn tiệc (tên bàn, khu vực, sức chứa tối đa, ghi chú).
4. `invites`: Danh sách khách mời, đường dẫn cá nhân hóa (`slug`), vai xưng hô (`role_key`), trạng thái RSVP (`pending`, `yes`, `no`), số người, buổi lễ tham dự, yêu cầu thực đơn, khóa ngoại `table_id`, thời điểm mở thiệp và phản hồi.
5. `invite_old_slugs`: Lưu lịch sử đường dẫn cũ khi gia chủ đổi slug để tự động chuyển hướng 301.
6. `albums`: Quản lý bộ sưu tập ảnh (công khai, mật khẩu, ẩn; bật/tắt quyền khách tải ảnh).
7. `photos`: Metadata ảnh (`file_key` ngẫu nhiên 32 ký tự hex tránh đoán đường dẫn), kích thước, trạng thái kiểm duyệt (`approved`, `pending`, `rejected`), nguồn (`owner`, `guest`).
8. `wishes`: Lời chúc khách mời, trạng thái kiểm duyệt, địa chỉ IP gửi.
9. `checklist_items`: Danh mục đầu việc chuẩn bị cưới, danh mục, người phụ trách, hạn hoàn thành, ngân sách dự kiến và thực chi.
10. `rate_events`: Nhật ký kiểm soát tần suất theo `scope` và IP/thiết bị.

## 3. Nguyên tắc bảo mật

- **Cách ly thư mục công khai:** Toàn bộ mã nguồn (`src/`, `config/`, `database/`, `views/`, `storage/`) nằm ngoài `public/`. Khi chạy bằng PHP built-in server, `public/router.php` chuẩn hóa đường dẫn, chặn traversal (`..`), tệp ẩn (`.env`, `.git`) và chỉ phục vụ danh sách đuôi tệp tĩnh cho phép.
- **Phòng chống XSS:** Mọi dữ liệu hiển thị trong view đều đi qua hàm escape `e()` sử dụng `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.
- **Phòng chống SQL Injection:** Toàn bộ câu lệnh SQL dùng tham số gắn kết (Prepared Statements) của PDO.
- **Phòng chống CSRF:** Token sinh ngẫu nhiên 32 byte bằng `random_bytes()`, kiểm tra bằng `hash_equals()` trên toàn bộ yêu cầu thay đổi trạng thái.
- **Bảo mật tệp tải lên:** Đổi tên tệp sang khóa ngẫu nhiên, xác thực kiểu MIME nội dung thực tế, tái mã hóa/thu nhỏ ảnh qua GD, không cho phép thực thi PHP trong thư mục `storage/uploads/`.
