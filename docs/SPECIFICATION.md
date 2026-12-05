# Đặc tả yêu cầu nghiệp vụ (BRD / SRS) - Dự án invitationCard

## 1. Tổng quan dự án

- **Tên dự án:** invitationCard
- **Đối tượng phục vụ chính:** Lễ thành hôn của Nguyễn Tuấn Kiệt và Nguyễn Thị Thanh Thúy.
- **Mục tiêu:** Xây dựng nền tảng thiệp cưới điện tử và quản lý sự kiện cưới hiện đại, toàn quyền sở hữu mã nguồn, không mã hóa, không phụ thuộc vào hạ tầng bên thứ ba, nâng cao trải nghiệm khách mời và tối ưu công tác tổ chức tiệc cưới cho gia chủ.

## 2. Nhóm người dùng mục tiêu

| Vai trò | Mô tả | Quyền hạn chính |
| :--- | :--- | :--- |
| Khách mời (Chung) | Người truy cập đường dẫn chính | Xem trang cưới, lịch trình, bản đồ, tải lịch `.ics`, xem album công khai, xác nhận tham dự, gửi lời chúc, quét mã VietQR mừng cưới, gửi ảnh kỷ niệm |
| Khách mời (Cá nhân hóa) | Người truy cập đường dẫn riêng `/moi/{slug}` hoặc `/{slug}` | Toàn bộ quyền khách chung kèm thiệp mở đầu ghi đúng tên, vai xưng hô cá nhân hóa và cập nhật trạng thái xác nhận tham dự riêng |
| Quản trị viên (Gia chủ) | Cô dâu, chú rể hoặc người phụ trách tổ chức | Toàn quyền quản trị nội dung, giao diện, khách mời, sơ đồ bàn tiệc, kiểm duyệt ảnh và lời chúc, quản lý công việc chuẩn bị, in ấn và sao lưu dữ liệu |

## 3. Ma trận đối chiếu và tính năng vượt trội

| Nhóm chức năng | Tính năng tiêu chuẩn | Nâng cấp vượt trội trên invitationCard |
| :--- | :--- | :--- |
| Mã nguồn và hạ tầng | Mã nguồn PHP chạy cục bộ với SQLite | Mã nguồn PHP 8+ thuần MVC PSR-4 hoàn toàn mở, không mã hóa, hỗ trợ cả SQLite và MySQL qua PDO, sẵn sàng chạy Docker, Apache và Nginx |
| Giao diện và thiệp mời | Nhiều mẫu giao diện, phân tách miễn phí / trả phí | 12 chủ đề cao cấp và 4 kiểu thiệp tương tác mở hoàn toàn, thiết kế mới từ đầu bằng CSS Variables, không bị giới hạn bản quyền |
| Cá nhân hóa khách mời | Link theo tên, xưng hô | 16 vai xưng hô chuẩn, tự động chuyển hướng 301 khi đổi slug, hỗ trợ nhập danh sách hàng loạt và tạo tin nhắn mời tức thì |
| Xác nhận tham dự (RSVP) | Xác nhận có / không, số người | Bổ sung lựa chọn buổi lễ tham dự (nhà trai / nhà gái / cả hai) và yêu cầu ẩm thực (bình thường / ăn chay / dị ứng) |
| Tổ chức tiệc cưới | Thống kê cơ bản | Bổ sung phân hệ Sơ đồ bàn tiệc (Table Planner) gắn trực tiếp với khách đã xác nhận và Danh mục công việc / ngân sách cưới (Checklist) |
| Mừng cưới (VietQR) | Mã QR tĩnh theo tài khoản | Kết hợp ảnh QR chính chủ Vietcombank 1027210627 và bộ sinh mã VietQR EMVCo động ngoại tuyến (chọn mệnh giá, lời nhắn chúc mừng) không gọi API bên thứ ba |
| Tương tác tại sảnh tiệc | Slideshow ảnh cơ bản | Màn hình trình chiếu trực tiếp tự động đồng bộ ảnh và lời chúc mới nhất kèm mã QR góc màn hình cho khách tương tác ngay tại tiệc |
| Xuất bản và in ấn | In thiệp cơ bản | Hỗ trợ in thiệp mời A5/A6 và in thẻ mã QR đặt bàn tiệc trực tiếp từ trình duyệt, kèm xuất CSV chuẩn UTF-8 BOM cho Excel |

## 4. Yêu cầu phi chức năng

- **Hiệu năng:** Thời gian tải trang đầu tiên dưới 1 giây trong mạng tiêu chuẩn; ảnh được tạo sẵn bản thu nhỏ tối ưu cho thiết bị di động; tệp tĩnh có header `Cache-Control` và `ETag`.
- **Bảo mật:**
  - Mật khẩu lưu bằng `password_hash()` (Bcrypt/Argon2).
  - Mọi biểu mẫu POST và yêu cầu AJAX thay đổi dữ liệu đều yêu cầu CSRF token hợp lệ.
  - Giới hạn tần suất (Rate Limiting) cho đăng nhập, mở khóa mật khẩu, gửi RSVP, gửi lời chúc và tải ảnh.
  - Kiểm tra định dạng ảnh bằng `getimagesize()` / `finfo` và giới hạn tổng số điểm ảnh chống tấn công tràn bộ nhớ.
  - Phiên làm việc áp dụng `HttpOnly`, `SameSite=Lax`, tự tái sinh session ID khi đăng nhập và hủy phiên khi đổi mật khẩu.
- **Khả năng truy cập và tương thích:** Tương thích tốt trên trình duyệt di động (Safari iOS, Chrome Android, trình duyệt nhúng trong Zalo và Messenger), hỗ trợ `prefers-reduced-motion`.
