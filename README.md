# invitationCard

Hệ thống trang cưới trực tuyến và thiệp mời cá nhân hóa dành cho lễ thành hôn của **Nguyễn Thiện Đoan** và **Nguyễn Thị Tuyết Anh**.

Dự án được xây dựng hoàn toàn bằng PHP 8+ thuần theo kiến trúc MVC chuẩn PSR-4, mã nguồn mở hoàn toàn (không mã hóa, không phụ thuộc máy chủ bên thứ ba), tối ưu trải nghiệm hiển thị trên di động, bảo mật chặt chẽ và dễ dàng triển khai trên máy cá nhân, Docker hoặc dịch vụ lưu trữ web tiêu chuẩn.

## Tính năng chính

### Trải nghiệm khách mời
- **Thiệp mời cá nhân hóa theo từng khách mời:** Mỗi khách có đường dẫn riêng (`/moi/{slug}` hoặc `/{slug}`) với 16 vai xưng hô chuẩn văn hóa Việt, tự động điều chỉnh lời chào và xưng hô xuyên suốt thiệp và trang cưới.
- **4 phong cách mở thiệp tương tác:** Phong bì niêm phong sáp, Thiệp gập cánh cửa, Cuộn thư truyền thống và Thiệp tối giản hiện đại.
- **12 giao diện chủ đề hoàn chỉnh:** Ngọc Ngà, Bạc Hà Thanh Lịch, Oải Hương Chiều, Hoàng Hôn Đất Nung, Tạp Chí Biên Tập, Đêm Sao Huyền Bí, Song Hỷ Truyền Thống, Sen Hồng Cố Đô, Men Lam Gốm Việt, Đại Tiệc Gatsby, Thiền Tối Giản và Địa Trung Hải.
- **Thông tin sự kiện và Âm lịch Việt Nam:** Tự động quy đổi ngày Âm lịch (thuật toán Hồ Ngọc Đức), đếm ngược trực tiếp đến giờ lễ, chỉ đường Google Maps và tải lịch sự kiện định dạng `.ics` (tương thích iOS, Android, Outlook, Google Calendar).
- **Xác nhận tham dự (RSVP) nâng cao:** Ghi nhận trạng thái tham dự, số lượng người đi cùng, địa điểm tham dự (nhà trai / nhà gái / cả hai) và yêu cầu thực đơn (thông thường / ăn chay / ghi chú dị ứng).
- **Sổ lời chúc và Album ảnh kỷ niệm:** Lightbox toàn màn hình, hỗ trợ mật khẩu bảo vệ trang hoặc từng album, khách quét mã QR tại sảnh tiệc để gửi ảnh kỷ niệm (`/gui-anh`).
- **Mừng cưới VietQR chuẩn EMVCo ngoại tuyến:** Tích hợp sẵn tài khoản Vietcombank `1027210627` (NGUYEN THIEN DOAN - PGD Sông Vệ) cùng ảnh mã QR gốc và bộ sinh mã QR động ngoại tuyến theo số tiền và lời nhắn của khách mời.
- **Đa ngôn ngữ:** Chuyển đổi linh hoạt giữa Tiếng Việt và Tiếng Anh.

### Quản trị và vận hành tiệc cưới
- **Chỉnh sửa trực tiếp trên trang (Inline Editor):** Chỉnh sửa văn bản, thay đổi chủ đề, xem trước bản nháp và xuất bản ngay trên giao diện chính.
- **Bảng điều khiển phân tích trực quan:** Thống kê tỷ lệ mở thiệp, tỷ lệ xác nhận tham dự theo nhà trai / nhà gái, tổng số khách dự kiến, số suất ăn chay và tiến độ công việc chuẩn bị.
- **Quản lý khách mời toàn diện:** Tạo khách lẻ, nhập hàng loạt từ danh sách, xuất tệp CSV (UTF-8 BOM mở chuẩn bằng Excel), tạo mẫu tin nhắn mời gửi qua Zalo / SMS, tự động chuyển hướng liên kết cũ khi đổi đường dẫn.
- **Sơ đồ bàn tiệc (Table Planner):** Tạo bàn tiệc theo khu vực và sức chứa, phân bổ khách mời đã xác nhận vào từng bàn và theo dõi số ghế trống.
- **Danh mục chuẩn bị cưới (Checklist & Ngân sách):** Theo dõi hạng mục công việc, hạn hoàn thành và chi phí dự kiến / thực tế.
- **Màn hình trình chiếu sảnh tiệc (`/trinh-chieu`):** Tự động cập nhật ảnh và lời chúc mới theo thời gian thực kèm mã QR để khách tại tiệc tương tác trực tiếp.
- **In thiệp giấy và thẻ QR bàn tiệc (`/admin/print`):** Tối ưu bản in PDF chuẩn khổ A5, A6 và thẻ đặt bàn.
- **Sao lưu dữ liệu và công cụ dòng lệnh:** Tải bản sao cơ sở dữ liệu ngay trong trang quản trị hoặc thao tác qua `bin/cli.php`.

## Yêu cầu hệ thống

- PHP >= 8.1 với các tiện ích mở rộng: `pdo_sqlite` (hoặc `pdo_mysql`), `gd`, `mbstring`, `fileinfo`, `json`. Tùy chọn `exif` (tự động xoay ảnh từ điện thoại) và `zip` (tải cả album dạng nén).
- Hoặc Docker / Docker Compose.

## Hướng dẫn khởi chạy nhanh

### 1. Chạy trên macOS / Linux
```bash
bash scripts/run_mac.sh
```
Mở trình duyệt tại `http://localhost:8686`.

### 2. Chạy trên Windows
Chạy tệp `scripts/run_win.bat` (yêu cầu PHP đã được cài đặt trong biến môi trường `PATH`).

### 3. Chạy bằng Docker
```bash
docker compose up -d --build
```
Ứng dụng hoạt động tại `http://localhost:8686`.

### 4. Triển khai trên Hosting (Apache / Nginx)
- Trỏ Document Root vào thư mục `public/`.
- Với Apache: tệp `public/.htaccess` đã cấu hình sẵn điều hướng và chặn truy cập thư mục hệ thống.
- Với Nginx: tham khảo cấu hình mẫu tại `docker/nginx.conf`.

## Tài khoản quản trị mặc định

Khi khởi động lần đầu, hệ thống tự động tạo cơ sở dữ liệu và dữ liệu mẫu cho lễ cưới của Nguyễn Thiện Đoan và Nguyễn Thị Tuyết Anh:
- **Trang quản trị:** `/admin`
- **Tên đăng nhập:** `admin`
- **Mật khẩu mặc định:** `DoanAnh@2026` (khuyến nghị đổi ngay sau lần đăng nhập đầu tiên tại mục Cài đặt -> Đổi mật khẩu, hoặc dùng lệnh CLI bên dưới).

### Lệnh dòng lệnh hỗ trợ (`bin/cli.php`)
```bash
php bin/cli.php status              # Kiểm tra trạng thái hệ thống và cơ sở dữ liệu
php bin/cli.php reset-password      # Đặt lại mật khẩu quản trị
php bin/cli.php backup              # Tạo bản sao lưu cơ sở dữ liệu
```

## Tài liệu kỹ thuật

- Đặc tả yêu cầu nghiệp vụ: `docs/SPECIFICATION.md`
- Kiến trúc hệ thống và bảo mật: `docs/ARCHITECTURE.md`
