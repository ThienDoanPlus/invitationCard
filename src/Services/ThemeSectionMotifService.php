<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Cung cấp họ phong cách kiến trúc (theme family) và họa tiết phân cách SVG đặc trưng
 * cho 7 mục nội dung [Cặp đôi, Lễ cưới, Địa điểm, Album, Gửi ảnh, Xác nhận, Lời chúc]
 * trên toàn bộ 30 chủ đề trang cưới.
 */
final class ThemeSectionMotifService
{
    /**
     * Trả về nhóm kiến trúc giao diện cho các mục nội dung bên dưới Hero.
     */
    public static function family(string $theme): string
    {
        return match ($theme) {
            'bac-ha', 'oai-huong', 'hoang-hon' => 'scrapbook',
            'hoai-co', 'dien-anh' => 'cinema',
            'hoang-kim', 'gatsby', 'dem-sao', 'hong-nhung', 'luc-bao' => 'royal',
            'song-hy', 'mai-dao', 'pho-hoi', 'cung-dinh', 'dong-ho' => 'heritage',
            'men-lam', 'bien-xanh', 'santorini' => 'coastal',
            'vuon-hoa', 'sen-hong', 'dong-que', 'hoa-sua', 'tim-hue' => 'poetic',
            'tap-chi', 'tinh-khoi', 'ngoc-trai', 'thien' => 'editorial',
            'provence' => 'postcard',
            'dat-nung' => 'boho',
            'pha-le' => 'crystal',
            default => 'royal',
        };
    }

    /**
     * Trả về SVG họa tiết phân cách dưới tiêu đề mỗi section đồng bộ hoàn hảo với chủ đề.
     */
    public static function ornament(string $theme): string
    {
        $inner = match ($theme) {
            // 01-03: Nhành lá & hoa pastel Scrapbook
            'bac-ha', 'oai-huong', 'hoang-hon' => '<path d="M10 12 Q42 8 72 12 M108 12 Q138 8 170 12" opacity="0.45"/>'
                . '<path d="M90 14 C84 6, 76 6, 74 11 C80 14, 85 15, 90 14 Z" fill="currentColor" opacity="0.82"/>'
                . '<path d="M90 14 C96 6, 104 6, 106 11 C100 14, 95 15, 90 14 Z" fill="currentColor" opacity="0.82"/>'
                . '<circle cx="90" cy="8" r="2.6" fill="currentColor"/>',

            // 04 & 24: Cuộn phim & khung ngắm điện ảnh
            'hoai-co', 'dien-anh' => '<path d="M8 12 H62 M118 12 H172" opacity="0.5"/>'
                . '<rect x="70" y="5" width="40" height="14" rx="2" stroke-width="1.2"/>'
                . '<path d="M75 5 V19 M105 5 V19" opacity="0.55"/>'
                . '<circle cx="90" cy="12" r="2.8" fill="currentColor"/>',

            // 05: Vòng nguyệt quế Hoàng kim
            'hoang-kim' => '<path d="M6 12 H60 M120 12 H174" opacity="0.45"/>'
                . '<path d="M72 16 C76 8, 84 5, 90 5 C96 5, 104 8, 108 16" stroke-width="1.2"/>'
                . '<polygon points="90,8 94,12 90,16 86,12" fill="currentColor"/>'
                . '<circle cx="66" cy="12" r="1.5" fill="currentColor"/><circle cx="114" cy="12" r="1.5" fill="currentColor"/>',

            // 06: Đồng xu cổ & nét triện Song hỷ
            'song-hy' => '<path d="M8 12 H66 M114 12 H172" opacity="0.55"/>'
                . '<circle cx="90" cy="12" r="7.5" stroke-width="1.4"/>'
                . '<rect x="86.8" y="8.8" width="6.4" height="6.4" stroke-width="1.2"/>'
                . '<path d="M66 9 H74 V15 H66 M114 9 H106 V15 H114" opacity="0.7"/>',

            // 07: Kẻ biên tập Tạp chí tối giản sắc nét
            'tap-chi' => '<path d="M12 12 H76 M104 12 H168" stroke-width="1.2"/>'
                . '<rect x="86" y="8" width="8" height="8" fill="currentColor" stroke="none"/>',

            // 08: Cành thảo mộc Vườn hoa
            'vuon-hoa' => '<path d="M10 12 H70 M110 12 H170" opacity="0.45"/>'
                . '<path d="M90 18 V5 M90 13 C82 11, 78 7, 79 4 C85 6, 89 9, 90 13 Z" fill="currentColor" opacity="0.8"/>'
                . '<path d="M90 13 C98 11, 102 7, 101 4 C95 6, 91 9, 90 13 Z" fill="currentColor" opacity="0.8"/>',

            // 09: Ngôi sao 4 cánh & trăng Đêm sao
            'dem-sao' => '<path d="M12 12 H68 M112 12 H168" opacity="0.45"/>'
                . '<path d="M90 2 L92.3 9.7 L100 12 L92.3 14.3 L90 22 L87.7 14.3 L80 12 L87.7 9.7 Z" fill="currentColor" stroke="none"/>'
                . '<circle cx="72" cy="12" r="1.4" fill="currentColor"/><circle cx="108" cy="12" r="1.4" fill="currentColor"/>',

            // 10: Vòm cầu vồng & mặt trời Boho Đất nung
            'dat-nung' => '<path d="M10 16 H64 M116 16 H170" opacity="0.45"/>'
                . '<path d="M72 16 A18 14 0 0 1 108 16" stroke-width="1.4"/>'
                . '<path d="M79 16 A11 8 0 0 1 101 16" stroke-width="1.2" opacity="0.7"/>'
                . '<circle cx="90" cy="14" r="3" fill="currentColor" stroke="none"/>',

            // 11: Búp sen nở Sen hồng
            'sen-hong' => '<path d="M10 14 H66 M114 14 H170" opacity="0.45"/>'
                . '<path d="M90 3 C94 9, 94 15, 90 19 C86 15, 86 9, 90 3 Z" fill="currentColor" stroke="none"/>'
                . '<path d="M90 19 C81 15, 76 10, 78 6 C85 9, 88 14, 90 19 Z" fill="currentColor" opacity="0.72" stroke="none"/>'
                . '<path d="M90 19 C99 15, 104 10, 102 6 C95 9, 92 14, 90 19 Z" fill="currentColor" opacity="0.72" stroke="none"/>',

            // 12: Hoa mai đào năm cánh
            'mai-dao' => '<path d="M12 12 H70 M110 12 H168" opacity="0.5"/>'
                . '<circle cx="90" cy="7.5" r="2.8" fill="currentColor" opacity="0.85" stroke="none"/>'
                . '<circle cx="94.4" cy="10.8" r="2.8" fill="currentColor" opacity="0.85" stroke="none"/>'
                . '<circle cx="92.8" cy="15.8" r="2.8" fill="currentColor" opacity="0.85" stroke="none"/>'
                . '<circle cx="87.2" cy="15.8" r="2.8" fill="currentColor" opacity="0.85" stroke="none"/>'
                . '<circle cx="85.6" cy="10.8" r="2.8" fill="currentColor" opacity="0.85" stroke="none"/>'
                . '<circle cx="90" cy="12" r="2" fill="#f7d165" stroke="none"/>',

            // 13: Dây đèn lồng Phố Hội
            'pho-hoi' => '<path d="M12 8 Q90 22 168 8" stroke-width="1.2" opacity="0.65"/>'
                . '<ellipse cx="90" cy="15" rx="6" ry="5" fill="currentColor" stroke="none"/>'
                . '<circle cx="56" cy="13" r="2.8" fill="currentColor" opacity="0.75" stroke="none"/>'
                . '<circle cx="124" cy="13" r="2.8" fill="currentColor" opacity="0.75" stroke="none"/>',

            // 14: Đường sóng gốm Men lam
            'men-lam' => '<path d="M12 6 H168 M12 18 H168" opacity="0.45"/>'
                . '<path d="M16 12 Q24 7 32 12 T48 12 T64 12 T78 12" stroke-width="1.2"/>'
                . '<path d="M102 12 Q110 7 118 12 T134 12 T150 12 T164 12" stroke-width="1.2"/>'
                . '<circle cx="90" cy="12" r="4" fill="currentColor" stroke="none"/>',

            // 15: Bông lúa vàng Đồng quê
            'dong-que' => '<path d="M12 12 H66 M114 12 H168" opacity="0.45"/>'
                . '<path d="M74 16 C82 9, 96 7, 108 12" stroke-width="1.4"/>'
                . '<ellipse cx="84" cy="9" rx="3.8" ry="1.8" transform="rotate(-24 84 9)" fill="currentColor" stroke="none"/>'
                . '<ellipse cx="93" cy="8" rx="3.8" ry="1.8" transform="rotate(-10 93 8)" fill="currentColor" stroke="none"/>'
                . '<ellipse cx="101" cy="10" rx="3.8" ry="1.8" transform="rotate(14 101 10)" fill="currentColor" stroke="none"/>',

            // 16: Chùm hoa sữa Hà Nội
            'hoa-sua' => '<path d="M12 12 H72 M108 12 H168" opacity="0.45"/>'
                . '<circle cx="90" cy="12" r="2.6" fill="currentColor" stroke="none"/>'
                . '<circle cx="84" cy="10" r="1.7" fill="currentColor" opacity="0.75" stroke="none"/>'
                . '<circle cx="96" cy="10" r="1.7" fill="currentColor" opacity="0.75" stroke="none"/>'
                . '<circle cx="87" cy="16" r="1.6" fill="currentColor" opacity="0.75" stroke="none"/>'
                . '<circle cx="93" cy="16" r="1.6" fill="currentColor" opacity="0.75" stroke="none"/>',

            // 17: Sóng biển xanh
            'bien-xanh' => '<path d="M14 12 Q30 5 46 12 T76 12" stroke-width="1.3"/>'
                . '<path d="M104 12 Q120 5 136 12 T166 12" stroke-width="1.3"/>'
                . '<circle cx="90" cy="12" r="3.6" fill="currentColor" stroke="none"/>',

            // 18: Nhịp cầu Trường Tiền Tím Huế
            'tim-hue' => '<path d="M12 16 H56 M124 16 H168" opacity="0.5"/>'
                . '<path d="M58 16 Q68 5 78 16 M78 16 Q90 3 102 16 M102 16 Q112 5 122 16" stroke-width="1.3"/>',

            // 19: Trái tim mảnh Tinh khôi
            'tinh-khoi' => '<path d="M16 12 H78 M102 12 H164" opacity="0.4"/>'
                . '<path d="M90 17.2 C90 17.2 82.8 12.8 82.8 8.8 C82.8 6.8 84.5 5.4 86.4 5.4 C87.8 5.4 89.2 6.2 90 7.4 C90.8 6.2 92.2 5.4 93.6 5.4 C95.5 5.4 97.2 6.8 97.2 8.8 C97.2 12.8 90 17.2 90 17.2 Z" stroke-width="1.2"/>',

            // 20: Khắc gỗ dân gian Đông Hồ
            'dong-ho' => '<path d="M12 12 H68 M112 12 H168" stroke-width="1.6"/>'
                . '<polygon points="90,3 100,12 90,21 80,12" fill="currentColor" stroke="none"/>'
                . '<circle cx="74" cy="12" r="2.2" fill="currentColor" stroke="none"/>'
                . '<circle cx="106" cy="12" r="2.2" fill="currentColor" stroke="none"/>',

            // 21: Quạt Art Deco Gatsby
            'gatsby' => '<path d="M8 18 H64 M116 18 H172" opacity="0.55"/>'
                . '<path d="M70 18 A20 14 0 0 1 110 18 Z" stroke-width="1.2"/>'
                . '<path d="M90 18 V4 M90 18 L78 7 M90 18 L102 7" opacity="0.75"/>',

            // 22: Mây & ấn Cung đình
            'cung-dinh' => '<path d="M10 12 H64 M116 12 H170" opacity="0.55"/>'
                . '<path d="M70 14 C72 8, 80 8, 82 12 C84 6, 96 6, 98 12 C100 8, 108 8, 110 14 Z" stroke-width="1.2"/>'
                . '<circle cx="90" cy="12" r="2.2" fill="currentColor" stroke="none"/>',

            // 23: Chuỗi ngọc trai
            'ngoc-trai' => '<circle cx="52" cy="12" r="1.8" fill="currentColor" opacity="0.35" stroke="none"/>'
                . '<circle cx="62" cy="12" r="2.2" fill="currentColor" opacity="0.5" stroke="none"/>'
                . '<circle cx="73" cy="12" r="2.8" fill="currentColor" opacity="0.68" stroke="none"/>'
                . '<circle cx="90" cy="12" r="5" fill="currentColor" opacity="0.88" stroke="none"/>'
                . '<circle cx="107" cy="12" r="2.8" fill="currentColor" opacity="0.68" stroke="none"/>'
                . '<circle cx="118" cy="12" r="2.2" fill="currentColor" opacity="0.5" stroke="none"/>'
                . '<circle cx="128" cy="12" r="1.8" fill="currentColor" opacity="0.35" stroke="none"/>',

            // 25: Sóng bưu chính Provence
            'provence' => '<path d="M14 9 Q26 5 38 9 T62 9 M14 15 Q26 11 38 15 T62 15" opacity="0.55"/>'
                . '<path d="M118 9 Q130 5 142 9 T166 9 M118 15 Q130 11 142 15 T166 15" opacity="0.55"/>'
                . '<circle cx="90" cy="12" r="6.5" stroke-dasharray="2 2"/>'
                . '<circle cx="90" cy="12" r="2.2" fill="currentColor" stroke="none"/>',

            // 26: Nét bút mực Thiền Wabi-Sabi
            'thien' => '<path d="M26 13 C64 9, 118 9, 154 13 C118 15, 64 15, 26 13 Z" fill="currentColor" opacity="0.72" stroke="none"/>'
                . '<rect x="86" y="7" width="8" height="8" rx="1" fill="#c63b2b" stroke="none"/>',

            // 27: Đóa hồng nhung
            'hong-nhung' => '<path d="M10 13 H70 M110 13 H170" opacity="0.5"/>'
                . '<circle cx="90" cy="12" r="6.2" stroke-width="1.2"/>'
                . '<path d="M87 12 C87 9.5, 91 9, 93 11 C94 13, 91 15.2, 88.5 14.5 C86.8 14, 87 11.5, 89.5 11.2" stroke-width="1.1"/>',

            // 28: Tinh thể pha lê
            'pha-le' => '<path d="M14 12 H72 M108 12 H166" opacity="0.45"/>'
                . '<polygon points="90,3 97,12 90,21 83,12" stroke-width="1.2"/>'
                . '<polygon points="90,7 93.5,12 90,17 86.5,12" fill="currentColor" opacity="0.45" stroke="none"/>',

            // 29: Đường Meander Hy Lạp Santorini
            'santorini' => '<path d="M12 16 H168 M12 6 H168" opacity="0.38"/>'
                . '<path d="M40 16 V8 H52 V14 H46 V11 M62 16 V8 H74 V14 H68 V11 M84 16 V8 H96 V14 H90 V11 M106 16 V8 H118 V14 H112 V11 M128 16 V8 H140 V14 H134 V11" stroke-width="1.3"/>',

            // 30: Mắt lông công Lục bảo
            'luc-bao' => '<path d="M10 13 Q42 6 70 13 M170 13 Q138 6 110 13" opacity="0.55"/>'
                . '<path d="M90 3 C82 9, 82 18, 90 21 C98 18, 98 9, 90 3 Z" stroke-width="1.2"/>'
                . '<circle cx="90" cy="12.5" r="3.2" fill="currentColor" stroke="none"/>',

            default => '<path d="M4 11 H66 M114 11 H176" opacity="0.45"/>'
                . '<polygon points="90,3 98,11 90,19 82,11"/>'
                . '<circle cx="90" cy="11" r="2.2" fill="currentColor"/>',
        };

        return '<svg class="section-ornament section-ornament--' . htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') . '" viewBox="0 0 180 24" width="160" height="20" fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . $inner
            . '</svg>';
    }
}
