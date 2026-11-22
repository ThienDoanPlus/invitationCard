<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Hệ thống đa ngôn ngữ i18n theo tệp tài nguyên lang/{locale}.php cho 6 ngôn ngữ (vi, en, zh, th, lo, fr) theo FR-06.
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

    /** Ánh xạ tương thích ngược từ cụm từ tiếng Việt sang khóa i18n chuẩn */
    private const LEGACY_KEY_MAP = [
        'Lễ Thành Hôn' => 'hero.ceremony',
        'Trân trọng kính mời' => 'card.cordially',
        'Mở Thiệp Mời' => 'hero.open_card',
        'Câu Chuyện Tình Yêu' => 'story.title',
        'Lịch Trình Sự Kiện' => 'venue.title',
        'Thêm vào lịch' => 'ceremony.add_calendar',
        'Chỉ đường bản đồ' => 'venue.directions',
        'Album Ảnh Cưới' => 'gallery.title',
        'Gửi Ảnh Kỷ Niệm' => 'guest_photo.heading',
        'Xác Nhận Tham Dự' => 'rsvp.title',
        'Sổ Lời Chúc' => 'wishes.title',
        'Hộp Mừng Cưới' => 'gift.title',
        'Ngày' => 'ceremony.days',
        'Giờ' => 'ceremony.hours',
        'Phút' => 'ceremony.minutes',
        'Giây' => 'ceremony.seconds',
        'Sẽ tham dự' => 'rsvp.yes',
        'Rất tiếc không thể tham dự' => 'rsvp.no',
        'Số lượng khách' => 'rsvp.guests',
        'Buổi lễ tham dự' => 'rsvp.event_choice',
        'Cả hai buổi lễ' => 'rsvp.event_both',
        'Tiệc Nhà Trai' => 'rsvp.event_groom',
        'Tiệc Nhà Gái' => 'rsvp.event_bride',
        'Yêu cầu ẩm thực' => 'rsvp.dietary',
        'Thực đơn tiêu chuẩn' => 'rsvp.diet_normal',
        'Thực đơn ăn chay' => 'rsvp.diet_veg',
        'Có ghi chú dị ứng' => 'rsvp.diet_allergy',
        'Gửi Xác Nhận' => 'rsvp.submit',
        'Gửi Lời Chúc' => 'wishes.submit',
        'Sao chép số tài khoản' => 'gift.copy_account',
        'Tải ảnh mã QR' => 'gift.download_qr',
        'Quản trị' => 'nav.admin',
        'Trình chiếu' => 'guest_photo.slideshow',
        'Bật nhạc nền' => 'music.play',
        'Tắt nhạc nền' => 'music.pause',
    ];

    /** @var array<string, array<string, string>> */
    private static array $cache = [];

    private string $locale;
    /** @var array<string, string> */
    private array $messages;
    /** @var array<string, string> */
    private array $fallbackMessages;

    public function __construct(string $locale = 'vi')
    {
        $this->locale = isset(self::SUPPORTED[$locale]) ? $locale : 'vi';
        $this->fallbackMessages = self::loadCatalog('vi');
        $this->messages = $this->locale === 'vi'
            ? $this->fallbackMessages
            : self::loadCatalog($this->locale);
    }

    /** @return array<string, string> */
    private static function loadCatalog(string $locale): array
    {
        if (isset(self::$cache[$locale])) {
            return self::$cache[$locale];
        }
        $path = dirname(__DIR__, 2) . '/lang/' . $locale . '.php';
        $loaded = is_file($path) ? require $path : [];
        self::$cache[$locale] = is_array($loaded) ? $loaded : [];

        return self::$cache[$locale];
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

    /**
     * Trả về tên thứ trong tuần theo ngôn ngữ hiện tại (0 = Chủ nhật .. 6 = Thứ bảy).
     */
    public function weekdayName(int $dayOfWeek): string
    {
        $map = [
            'vi' => ['Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy'],
            'en' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'zh' => ['星期日', '星期一', '星期二', '星期三', '星期四', '星期五', '星期六'],
            'th' => ['วันอาทิตย์', 'วันจันทร์', 'วันอังคาร', 'วันพุธ', 'วันพฤหัสบดี', 'วันศุกร์', 'วันเสาร์'],
            'lo' => ['ວັນອາທິດ', 'ວັນຈັນ', 'ວັນອັງຄານ', 'ວັນພຸດ', 'ວັນພະຫັດ', 'ວັນສຸກ', 'ວັນເສົາ'],
            'fr' => ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
        ];
        $list = $map[$this->locale] ?? $map['vi'];

        return $list[$dayOfWeek % 7] ?? $list[0];
    }

    /**
     * Dịch theo khóa i18n chuẩn (ví dụ `nav.couple`) hoặc cụm từ tiếng Việt cũ, hỗ trợ tham số `{param}`.
     *
     * @param array<string, string|int> $params
     */
    public function t(string $key, array $params = []): string
    {
        $resolvedKey = self::LEGACY_KEY_MAP[$key] ?? $key;
        $text = $this->messages[$resolvedKey]
            ?? $this->fallbackMessages[$resolvedKey]
            ?? $key;

        if ($params !== []) {
            foreach ($params as $pKey => $pVal) {
                $text = str_replace('{' . $pKey . '}', (string) $pVal, $text);
            }
        }

        return $text;
    }

    /**
     * Xuất tập từ điển i18n cho phía JavaScript trình duyệt.
     *
     * @return array<string, string>
     */
    public function clientMessages(): array
    {
        return array_merge($this->fallbackMessages, $this->messages);
    }

    /**
     * Định dạng ngày cưới theo đặc thù văn hóa từng ngôn ngữ (BR-06.2).
     *
     * @return array{primary: string, secondary: string}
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
     * Điều chỉnh câu chào khách theo chuẩn quốc tế cho tiếng Anh, tiếng Pháp và tiếng Trung (BR-06.2).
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
