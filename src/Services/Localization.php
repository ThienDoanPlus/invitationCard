<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Quản lý song ngữ Tiếng Việt và Tiếng Anh cho giao diện khách mời.
 */
final class Localization
{
    private string $locale;

    /** @var array<string, string> */
    private const EN = [
        'Lễ Thành Hôn' => 'Wedding Celebration',
        'Trân trọng kính mời' => 'Cordially Invites You',
        'Mở Thiệp Mời' => 'Open Invitation',
        'Câu Chuyện Tình Yêu' => 'Our Love Story',
        'Lịch Trình Sự Kiện' => 'Wedding Schedule',
        'Thêm vào lịch' => 'Add to Calendar',
        'Chỉ đường bản đồ' => 'View on Map',
        'Album Ảnh Cưới' => 'Wedding Gallery',
        'Gửi Ảnh Kỷ Niệm' => 'Share Your Photos',
        'Xác Nhận Tham Dự' => 'RSVP',
        'Sổ Lời Chúc' => 'Wedding Wishes',
        'Hộp Mừng Cưới' => 'Wedding Gift',
        'Ngày' => 'Days',
        'Giờ' => 'Hours',
        'Phút' => 'Minutes',
        'Giây' => 'Seconds',
        'Sẽ tham dự' => 'Joyfully Accepts',
        'Rất tiếc không thể tham dự' => 'Regretfully Declines',
        'Số lượng khách' => 'Number of Guests',
        'Buổi lễ tham dự' => 'Ceremony Attendance',
        'Cả hai buổi lễ' => 'Both Ceremonies',
        'Tiệc Nhà Trai' => 'Groom Reception',
        'Tiệc Nhà Gái' => 'Bride Reception',
        'Yêu cầu ẩm thực' => 'Dietary Preference',
        'Thực đơn tiêu chuẩn' => 'Standard Menu',
        'Thực đơn ăn chay' => 'Vegetarian Menu',
        'Có ghi chú dị ứng' => 'Allergy Note',
        'Gửi Xác Nhận' => 'Confirm Attendance',
        'Gửi Lời Chúc' => 'Send Wishes',
        'Sao chép số tài khoản' => 'Copy Account Number',
        'Tải ảnh mã QR' => 'Download QR Image',
        'Quản trị' => 'Admin',
        'Trình chiếu' => 'Slideshow',
        'Bật nhạc nền' => 'Play Music',
        'Tắt nhạc nền' => 'Pause Music',
    ];

    public function __construct(string $locale = 'vi')
    {
        $this->locale = $locale === 'en' ? 'en' : 'vi';
    }

    public function code(): string
    {
        return $this->locale;
    }

    public function t(string $vi): string
    {
        if ($this->locale === 'en' && isset(self::EN[$vi])) {
            return self::EN[$vi];
        }

        return $vi;
    }
}
