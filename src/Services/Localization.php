<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Hỗ trợ đa ngôn ngữ và bản địa hóa văn hóa cho 6 ngôn ngữ (vi, en, zh, th, lo, fr) theo FR-06.
 */
final class Localization
{
    public const SUPPORTED = [
        'vi' => 'Tiếng Việt',
        'en' => 'English',
        'zh' => '中文',
        'th' => 'ไทย',
        'lo' => 'ລາວ',
        'fr' => 'Français',
    ];

    private string $locale;

    /** @var array<string, array<string, string>> */
    private const DICT = [
        'en' => [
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
        ],
        'zh' => [
            'Lễ Thành Hôn' => '结婚典礼',
            'Trân trọng kính mời' => '诚挚邀请',
            'Mở Thiệp Mời' => '打开请柬',
            'Câu Chuyện Tình Yêu' => '我们的爱情故事',
            'Lịch Trình Sự Kiện' => '婚礼日程',
            'Thêm vào lịch' => '添加到日历',
            'Chỉ đường bản đồ' => '查看地图',
            'Album Ảnh Cưới' => '婚纱相册',
            'Gửi Ảnh Kỷ Niệm' => '上传婚礼照片',
            'Xác Nhận Tham Dự' => '出席确认',
            'Sổ Lời Chúc' => '祝福留言',
            'Hộp Mừng Cưới' => '婚礼礼金',
            'Ngày' => '天',
            'Giờ' => '时',
            'Phút' => '分',
            'Giây' => '秒',
            'Sẽ tham dự' => '准时出席',
            'Rất tiếc không thể tham dự' => '遗憾缺席',
            'Gửi Xác Nhận' => '提交确认',
            'Gửi Lời Chúc' => '发送祝福',
            'Sao chép số tài khoản' => '复制账号',
            'Tải ảnh mã QR' => '保存二维码',
            'Quản trị' => '管理',
            'Trình chiếu' => '现场大屏',
            'Bật nhạc nền' => '播放音乐',
            'Tắt nhạc nền' => '暂停音乐',
        ],
        'th' => [
            'Lễ Thành Hôn' => 'พิธีมงคลสมรส',
            'Trân trọng kính mời' => 'ขอเรียนเชิญ',
            'Mở Thiệp Mời' => 'เปิดการ์ดเชิญ',
            'Câu Chuyện Tình Yêu' => 'เรื่องราวความรักของเรา',
            'Lịch Trình Sự Kiện' => 'กำหนดการพิธี',
            'Chỉ đường bản đồ' => 'ดูแผนที่',
            'Album Ảnh Cưới' => 'อัลบั้มภาพงานแต่ง',
            'Gửi Ảnh Kỷ Niệm' => 'ส่งภาพความทรงจำ',
            'Xác Nhận Tham Dự' => 'ยืนยันการเข้าร่วมงาน',
            'Sổ Lời Chúc' => 'คำอวยพร',
            'Hộp Mừng Cưới' => 'ร่วมแสดงความยินดี',
            'Ngày' => 'วัน',
            'Giờ' => 'ชม.',
            'Phút' => 'นาที',
            'Giây' => 'วินาที',
            'Sẽ tham dự' => 'ยินดีเข้าร่วมงาน',
            'Rất tiếc không thể tham dự' => 'ขออภัยไม่สามารถเข้าร่วมได้',
            'Gửi Xác Nhận' => 'ส่งคำยืนยัน',
            'Gửi Lời Chúc' => 'ส่งคำอวยพร',
            'Sao chép số tài khoản' => 'คัดลอกเลขบัญชี',
            'Tải ảnh mã QR' => 'บันทึกคิวอาร์โค้ด',
            'Quản trị' => 'ผู้ดูแล',
            'Trình chiếu' => 'สไลด์โชว์',
            'Bật nhạc nền' => 'เปิดเพลง',
            'Tắt nhạc nền' => 'ปิดเพลง',
        ],
        'lo' => [
            'Lễ Thành Hôn' => 'ພິທີມຸງຄຸນສົມລົດ',
            'Trân trọng kính mời' => 'ຂໍເຊີນດ້ວຍຄວາມນັບຖື',
            'Mở Thiệp Mời' => 'ເປີດບັດເຊີນ',
            'Câu Chuyện Tình Yêu' => 'ເລື່ອງລາວຄວາມຮັກ',
            'Lịch Trình Sự Kiện' => 'ກຳນົດການພິທີ',
            'Chỉ đường bản đồ' => 'ເບິ່ງແຜນທີ່',
            'Album Ảnh Cưới' => 'ອະລະບ້ຳຮູບແຕ່ງດອງ',
            'Gửi Ảnh Kỷ Niệm' => 'ສົ່ງຮູບພາບທີ່ລະນຶກ',
            'Xác Nhận Tham Dự' => 'ຢືນຢັນການເຂົ້າຮ່ວມ',
            'Sổ Lời Chúc' => 'ຄຳອວຍພອນ',
            'Hộp Mừng Cưới' => 'ຂອງຂວັນວັນແຕ່ງດອງ',
            'Ngày' => 'ມື້',
            'Giờ' => 'ຊົ່ວໂມງ',
            'Phút' => 'ນາທີ',
            'Giây' => 'ວິນາທີ',
            'Sẽ tham dự' => 'ຈະເຂົ້າຮ່ວມ',
            'Rất tiếc không thể tham dự' => 'ບໍ່ສາມາດເຂົ້າຮ່ວມໄດ້',
            'Gửi Xác Nhận' => 'ສົ່ງການຢືນຢັນ',
            'Gửi Lời Chúc' => 'ສົ່ງຄຳອວຍພອນ',
            'Sao chép số tài khoản' => 'ຄັດລອກເລກບັນຊີ',
            'Tải ảnh mã QR' => 'ດາວໂຫຼດ QR',
            'Quản trị' => 'ຜູ້ດູແລ',
            'Trình chiếu' => 'ສະໄລ້ໂຊ',
            'Bật nhạc nền' => 'ເປີດເພງ',
            'Tắt nhạc nền' => 'ປິດເພງ',
        ],
        'fr' => [
            'Lễ Thành Hôn' => 'Célébration de Mariage',
            'Trân trọng kính mời' => 'Vous invitent chaleureusement',
            'Mở Thiệp Mời' => 'Ouvrir l’invitation',
            'Câu Chuyện Tình Yêu' => 'Notre Histoire',
            'Lịch Trình Sự Kiện' => 'Programme du Mariage',
            'Chỉ đường bản đồ' => 'Voir sur la carte',
            'Album Ảnh Cưới' => 'Galerie Photo',
            'Gửi Ảnh Kỷ Niệm' => 'Partager vos photos',
            'Xác Nhận Tham Dự' => 'Confirmer votre présence',
            'Sổ Lời Chúc' => 'Livre d’Or',
            'Hộp Mừng Cưới' => 'Cadeau de Mariage',
            'Ngày' => 'Jours',
            'Giờ' => 'Heures',
            'Phút' => 'Minutes',
            'Giây' => 'Secondes',
            'Sẽ tham dự' => 'Sera présent(e)',
            'Rất tiếc không thể tham dự' => 'Ne pourra pas assister',
            'Gửi Xác Nhận' => 'Envoyer la réponse',
            'Gửi Lời Chúc' => 'Envoyer mes vœux',
            'Sao chép số tài khoản' => 'Copier le RIB',
            'Tải ảnh mã QR' => 'Télécharger le QR',
            'Quản trị' => 'Administration',
            'Trình chiếu' => 'Diaporama',
            'Bật nhạc nền' => 'Lire la musique',
            'Tắt nhạc nền' => 'Mettre en pause',
        ],
    ];

    public function __construct(string $locale = 'vi')
    {
        $this->locale = isset(self::SUPPORTED[$locale]) ? $locale : 'vi';
    }

    /**
     * Nhận diện ngôn ngữ từ header Accept-Language của trình duyệt (BR-06.1).
     */
    public static function detectFromHeader(string $acceptLanguage, string $fallback = 'vi'): string
    {
        if (trim($acceptLanguage) !== '') {
            $parts = explode(',', $acceptLanguage);
            foreach ($parts as $part) {
                $code = strtolower(substr(trim(explode(';', $part)[0]), 0, 2));
                if (isset(self::SUPPORTED[$code])) {
                    return $code;
                }
            }
        }

        return isset(self::SUPPORTED[$fallback]) ? $fallback : 'vi';
    }

    public function code(): string
    {
        return $this->locale;
    }

    public function t(string $vi): string
    {
        if ($this->locale !== 'vi' && isset(self::DICT[$this->locale][$vi])) {
            return self::DICT[$this->locale][$vi];
        }

        return $vi;
    }

    /**
     * Định dạng ngày cưới theo đặc thù văn hóa từng ngôn ngữ (BR-06.2).
     */
    public function formatCulturalDate(string $solarDate): array
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $solarDate, $m)) {
            return ['primary' => $solarDate, 'secondary' => ''];
        }

        $y = (int) $m[1];
        $mo = (int) $m[2];
        $d = (int) $m[3];
        $lunar = LunarCalendar::convertSolar2Lunar($d, $mo, $y, 7.0);

        return match ($this->locale) {
            'th' => [
                'primary' => sprintf('%02d / %02d / พ.ศ. %d', $d, $mo, $y + 543),
                'secondary' => sprintf('AD %04d-%02d-%02d', $y, $mo, $d),
            ],
            'zh' => [
                'primary' => sprintf('%04d年%02d月%02d日', $y, $mo, $d),
                'secondary' => sprintf('农历 %02d月%02d日 (%s)', $lunar['month'], $lunar['day'], $lunar['can_chi']),
            ],
            'en' => [
                'primary' => date('F j, Y', (int) strtotime($solarDate)),
                'secondary' => '',
            ],
            'fr' => [
                'primary' => sprintf('%02d/%02d/%04d', $d, $mo, $y),
                'secondary' => '',
            ],
            'lo' => [
                'primary' => sprintf('%02d / %02d / %04d', $d, $mo, $y),
                'secondary' => '',
            ],
            default => [
                'primary' => sprintf('%02d . %02d . %04d', $d, $mo, $y),
                'secondary' => 'Nhằm ' . $lunar['formatted'] . ' (Âm lịch)',
            ],
        };
    }

    /**
     * Điều chỉnh câu chào khách theo chuẩn quốc tế cho tiếng Anh và tiếng Pháp (BR-06.2).
     */
    public function formatInternationalGreeting(string $guestName, string $defaultViGreeting): string
    {
        $clean = trim($guestName);
        if ($this->locale === 'en') {
            return $clean !== '' ? 'Dear Mr. & Mrs. / ' . $clean : 'Dear Honored Guest';
        }
        if ($this->locale === 'fr') {
            return $clean !== '' ? 'Cher(e) M. & Mme ' . $clean : 'Cher(e) Invité(e)';
        }
        if ($this->locale === 'zh') {
            return $clean !== '' ? '诚挚邀请 ' . $clean : '诚挚邀请各位来宾';
        }

        return $defaultViGreeting;
    }
}
