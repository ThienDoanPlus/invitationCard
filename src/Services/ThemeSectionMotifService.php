<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Cung cấp họ phong cách kiến trúc (theme family), họa tiết phân cách SVG đặc trưng
 * và họa tiết 4 góc (corner filigree) cho toàn bộ 30 chủ đề trang cưới.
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
     * Trả về SVG họa tiết phân cách tinh xảo (260x34) dưới tiêu đề mỗi section đồng bộ hoàn hảo với từng chủ đề.
     */
    public static function ornament(string $theme): string
    {
        $inner = match ($theme) {
            // 01-03: Nhành lá & cánh hoa pastel Scrapbook đối xứng
            'bac-ha', 'oai-huong', 'hoang-hon' => '<path d="M12 17 Q54 11 94 17 M166 17 Q206 11 248 17" opacity="0.45"/>'
                . '<path d="M36 17 Q68 23 94 17 M224 17 Q192 23 166 17" opacity="0.28" stroke-dasharray="2 3"/>'
                . '<path d="M130 20 C121 9, 110 8, 106 15 C114 20, 122 22, 130 20 Z" fill="currentColor" stroke="none" opacity="0.82"/>'
                . '<path d="M130 20 C139 9, 150 8, 154 15 C146 20, 138 22, 130 20 Z" fill="currentColor" stroke="none" opacity="0.82"/>'
                . '<path d="M104 16 C97 11, 90 12, 88 17 C94 19, 99 19, 104 16 Z" fill="currentColor" stroke="none" opacity="0.52"/>'
                . '<path d="M156 16 C163 11, 170 12, 172 17 C166 19, 161 19, 156 16 Z" fill="currentColor" stroke="none" opacity="0.52"/>'
                . '<circle cx="130" cy="11" r="3.4" fill="currentColor" stroke="none"/>'
                . '<circle cx="76" cy="16" r="1.8" fill="currentColor" stroke="none" opacity="0.6"/>'
                . '<circle cx="184" cy="16" r="1.8" fill="currentColor" stroke="none" opacity="0.6"/>',

            // 04 & 24: Cuộn phim 35mm & khung ngắm điện ảnh cổ điển
            'hoai-co', 'dien-anh' => '<path d="M10 17 H84 M176 17 H250" opacity="0.48"/>'
                . '<path d="M24 12 H78 M182 12 H236 M24 22 H78 M182 22 H236" opacity="0.24"/>'
                . '<rect x="94" y="6" width="72" height="22" rx="3" stroke-width="1.25"/>'
                . '<path d="M102 6 V28 M158 6 V28" opacity="0.58"/>'
                . '<rect x="96.5" y="9" width="3" height="3" fill="currentColor" stroke="none" opacity="0.65"/>'
                . '<rect x="96.5" y="22" width="3" height="3" fill="currentColor" stroke="none" opacity="0.65"/>'
                . '<rect x="160.5" y="9" width="3" height="3" fill="currentColor" stroke="none" opacity="0.65"/>'
                . '<rect x="160.5" y="22" width="3" height="3" fill="currentColor" stroke="none" opacity="0.65"/>'
                . '<polygon points="130,10 137,17 130,24 123,17" fill="currentColor" stroke="none" opacity="0.88"/>',

            // 05: Vòng nguyệt quế & vương miện Baroque Hoàng kim
            'hoang-kim' => '<path d="M8 17 H82 M178 17 H252" opacity="0.45"/>'
                . '<path d="M54 17 C68 9, 82 9, 96 17 C82 25, 68 25, 54 17 Z" opacity="0.4"/>'
                . '<path d="M206 17 C192 9, 178 9, 164 17 C178 25, 192 25, 206 17 Z" opacity="0.4"/>'
                . '<path d="M100 24 C106 10, 118 5, 130 5 C142 5, 154 10, 160 24" stroke-width="1.3"/>'
                . '<path d="M108 26 C114 16, 122 12, 130 12 C138 12, 146 16, 152 26" opacity="0.58"/>'
                . '<polygon points="130,10 137,17 130,24 123,17" fill="currentColor" stroke="none"/>'
                . '<circle cx="88" cy="17" r="2.2" fill="currentColor" stroke="none"/>'
                . '<circle cx="172" cy="17" r="2.2" fill="currentColor" stroke="none"/>',

            // 06: Đồng xu cổ, hồi văn & ấn triện Song hỷ
            'song-hy' => '<path d="M10 17 H82 M178 17 H250" opacity="0.52"/>'
                . '<path d="M52 12 H76 V22 H52 M208 12 H184 V22 H208" opacity="0.62"/>'
                . '<path d="M82 11 H98 V23 H82 M178 11 H162 V23 H178" stroke-width="1.2" opacity="0.78"/>'
                . '<circle cx="130" cy="17" r="11" stroke-width="1.45"/>'
                . '<circle cx="130" cy="17" r="8.2" opacity="0.5"/>'
                . '<rect x="125.8" y="12.8" width="8.4" height="8.4" stroke-width="1.35"/>'
                . '<circle cx="44" cy="17" r="2" fill="currentColor" stroke="none"/>'
                . '<circle cx="216" cy="17" r="2" fill="currentColor" stroke="none"/>',

            // 07: Kẻ biên tập Tạp chí cao cấp
            'tap-chi' => '<path d="M14 17 H106 M154 17 H246" stroke-width="1.25"/>'
                . '<path d="M40 13 H102 M158 13 H220 M40 21 H102 M158 21 H220" opacity="0.28"/>'
                . '<rect x="122" y="9" width="16" height="16" stroke-width="1.25"/>'
                . '<rect x="126.5" y="13.5" width="7" height="7" fill="currentColor" stroke="none"/>',

            // 08: Cành thảo mộc & hoa lá Vườn hoa
            'vuon-hoa' => '<path d="M12 17 H94 M166 17 H248" opacity="0.45"/>'
                . '<path d="M130 28 V6" stroke-width="1.25"/>'
                . '<path d="M130 19 C118 16, 112 10, 114 5 C122 8, 128 13, 130 19 Z" fill="currentColor" stroke="none" opacity="0.82"/>'
                . '<path d="M130 19 C142 16, 148 10, 146 5 C138 8, 132 13, 130 19 Z" fill="currentColor" stroke="none" opacity="0.82"/>'
                . '<path d="M130 25 C120 24, 114 20, 112 16 C120 17, 126 20, 130 25 Z" fill="currentColor" stroke="none" opacity="0.52"/>'
                . '<path d="M130 25 C140 24, 146 20, 148 16 C140 17, 134 20, 130 25 Z" fill="currentColor" stroke="none" opacity="0.52"/>'
                . '<circle cx="98" cy="17" r="2.2" fill="currentColor" stroke="none" opacity="0.7"/>'
                . '<circle cx="162" cy="17" r="2.2" fill="currentColor" stroke="none" opacity="0.7"/>',

            // 09: Trăng lưỡi liềm & chòm sao Đêm sao
            'dem-sao' => '<path d="M14 17 H88 M172 17 H246" opacity="0.45"/>'
                . '<path d="M130 3 L133.4 13.6 L144 17 L133.4 20.4 L130 31 L126.6 20.4 L116 17 L126.6 13.6 Z" fill="currentColor" stroke="none"/>'
                . '<path d="M98 11 L99.6 15.4 L104 17 L99.6 18.6 L98 23 L96.4 18.6 L92 17 L96.4 15.4 Z" fill="currentColor" stroke="none" opacity="0.72"/>'
                . '<path d="M162 11 L163.6 15.4 L168 17 L163.6 18.6 L162 23 L160.4 18.6 L156 17 L160.4 15.4 Z" fill="currentColor" stroke="none" opacity="0.72"/>'
                . '<circle cx="74" cy="17" r="1.8" fill="currentColor" stroke="none" opacity="0.6"/>'
                . '<circle cx="186" cy="17" r="1.8" fill="currentColor" stroke="none" opacity="0.6"/>',

            // 10: Vòm cầu vồng & mặt trời tia sáng Boho Đất nung
            'dat-nung' => '<path d="M12 24 H84 M176 24 H248" opacity="0.48"/>'
                . '<path d="M98 24 A32 22 0 0 1 162 24" stroke-width="1.45"/>'
                . '<path d="M108 24 A22 15 0 0 1 152 24" stroke-width="1.2" opacity="0.72"/>'
                . '<path d="M118 24 A12 8 0 0 1 142 24" stroke-width="1.1" opacity="0.52"/>'
                . '<circle cx="130" cy="21" r="4" fill="currentColor" stroke="none"/>'
                . '<path d="M130 4 V9 M114 8 L117 12 M146 8 L143 12" stroke-width="1.2" opacity="0.65"/>',

            // 11: Đóa sen hồng mãn khai đối xứng
            'sen-hong' => '<path d="M12 22 H84 M176 22 H248" opacity="0.45"/>'
                . '<path d="M52 22 Q70 14 88 22 M208 22 Q190 14 172 22" opacity="0.38"/>'
                . '<path d="M130 4 C136 12, 136 21, 130 27 C124 21, 124 12, 130 4 Z" fill="currentColor" stroke="none"/>'
                . '<path d="M130 27 C118 22, 111 15, 113 9 C122 13, 127 19, 130 27 Z" fill="currentColor" stroke="none" opacity="0.76"/>'
                . '<path d="M130 27 C142 22, 149 15, 147 9 C138 13, 133 19, 130 27 Z" fill="currentColor" stroke="none" opacity="0.76"/>'
                . '<path d="M130 27 C112 25, 102 20, 100 15 C110 17, 120 21, 130 27 Z" fill="currentColor" stroke="none" opacity="0.46"/>'
                . '<path d="M130 27 C148 25, 158 20, 160 15 C150 17, 140 21, 130 27 Z" fill="currentColor" stroke="none" opacity="0.46"/>'
                . '<circle cx="88" cy="22" r="2" fill="currentColor" stroke="none"/>'
                . '<circle cx="172" cy="22" r="2" fill="currentColor" stroke="none"/>',

            // 12: Cành hoa mai đào mùa xuân
            'mai-dao' => '<path d="M12 18 Q64 10 104 18 M248 18 Q196 10 156 18" opacity="0.52"/>'
                . '<circle cx="130" cy="9.5" r="4" fill="currentColor" opacity="0.86" stroke="none"/>'
                . '<circle cx="136.5" cy="14.2" r="4" fill="currentColor" opacity="0.86" stroke="none"/>'
                . '<circle cx="134" cy="21.8" r="4" fill="currentColor" opacity="0.86" stroke="none"/>'
                . '<circle cx="126" cy="21.8" r="4" fill="currentColor" opacity="0.86" stroke="none"/>'
                . '<circle cx="123.5" cy="14.2" r="4" fill="currentColor" opacity="0.86" stroke="none"/>'
                . '<circle cx="130" cy="16.2" r="2.8" fill="#f7d165" stroke="none"/>'
                . '<circle cx="94" cy="16" r="2.6" fill="currentColor" opacity="0.55" stroke="none"/>'
                . '<circle cx="166" cy="16" r="2.6" fill="currentColor" opacity="0.55" stroke="none"/>',

            // 13: Dây đèn lồng lung linh Phố Hội
            'pho-hoi' => '<path d="M14 9 Q130 28 246 9" stroke-width="1.25" opacity="0.65"/>'
                . '<path d="M130 14 V28" stroke-width="1.1" opacity="0.6"/>'
                . '<ellipse cx="130" cy="19" rx="9" ry="7" fill="currentColor" stroke="none"/>'
                . '<path d="M126 12 H134 M126 26 H134" stroke-width="1.6"/>'
                . '<ellipse cx="82" cy="17" rx="5" ry="4" fill="currentColor" opacity="0.72" stroke="none"/>'
                . '<ellipse cx="178" cy="17" rx="5" ry="4" fill="currentColor" opacity="0.72" stroke="none"/>'
                . '<circle cx="48" cy="14" r="2.4" fill="currentColor" opacity="0.55" stroke="none"/>'
                . '<circle cx="212" cy="14" r="2.4" fill="currentColor" opacity="0.55" stroke="none"/>',

            // 14: Sóng gốm & bông cúc Men lam Bát Tràng
            'men-lam' => '<path d="M14 7 H246 M14 27 H246" opacity="0.42"/>'
                . '<path d="M18 17 Q28 10 38 17 T58 17 T78 17 T98 17" stroke-width="1.3"/>'
                . '<path d="M162 17 Q172 10 182 17 T202 17 T222 17 T242 17" stroke-width="1.3"/>'
                . '<circle cx="130" cy="17" r="7.5" stroke-width="1.2"/>'
                . '<circle cx="130" cy="17" r="4" fill="currentColor" stroke="none"/>'
                . '<circle cx="114" cy="17" r="2" fill="currentColor" stroke="none" opacity="0.7"/>'
                . '<circle cx="146" cy="17" r="2" fill="currentColor" stroke="none" opacity="0.7"/>',

            // 15: Đôi bông lúa vàng Đồng quê
            'dong-que' => '<path d="M12 18 H82 M178 18 H248" opacity="0.45"/>'
                . '<path d="M90 24 C104 12, 120 10, 130 18 C140 10, 156 12, 170 24" stroke-width="1.35"/>'
                . '<ellipse cx="104" cy="13" rx="5" ry="2.2" transform="rotate(-24 104 13)" fill="currentColor" stroke="none"/>'
                . '<ellipse cx="116" cy="11" rx="5" ry="2.2" transform="rotate(-12 116 11)" fill="currentColor" stroke="none"/>'
                . '<ellipse cx="156" cy="13" rx="5" ry="2.2" transform="rotate(24 156 13)" fill="currentColor" stroke="none"/>'
                . '<ellipse cx="144" cy="11" rx="5" ry="2.2" transform="rotate(12 144 11)" fill="currentColor" stroke="none"/>'
                . '<circle cx="130" cy="18" r="3" fill="currentColor" stroke="none"/>',

            // 16: Chùm hoa sữa Hà Nội tinh khôi
            'hoa-sua' => '<path d="M14 17 H94 M166 17 H246" opacity="0.45"/>'
                . '<path d="M104 17 Q117 11 130 17 Q143 11 156 17" opacity="0.5"/>'
                . '<circle cx="130" cy="17" r="3.4" fill="currentColor" stroke="none"/>'
                . '<circle cx="122" cy="13" r="2.3" fill="currentColor" opacity="0.78" stroke="none"/>'
                . '<circle cx="138" cy="13" r="2.3" fill="currentColor" opacity="0.78" stroke="none"/>'
                . '<circle cx="124" cy="22" r="2.2" fill="currentColor" opacity="0.72" stroke="none"/>'
                . '<circle cx="136" cy="22" r="2.2" fill="currentColor" opacity="0.72" stroke="none"/>'
                . '<circle cx="130" cy="9" r="2" fill="currentColor" opacity="0.65" stroke="none"/>',

            // 17: Sóng biển xanh & vỏ sò ngọc
            'bien-xanh' => '<path d="M14 17 Q32 8 50 17 T86 17 T112 17" stroke-width="1.35"/>'
                . '<path d="M148 17 Q166 8 184 17 T220 17 T246 17" stroke-width="1.35"/>'
                . '<path d="M118 22 C118 11, 142 11, 142 22 Z" stroke-width="1.25"/>'
                . '<path d="M130 22 V12 M130 22 L123 14 M130 22 L137 14" opacity="0.7"/>'
                . '<circle cx="130" cy="22" r="2.6" fill="currentColor" stroke="none"/>',

            // 18: Nhịp cầu Trường Tiền Tím Huế
            'tim-hue' => '<path d="M12 24 H66 M194 24 H248" opacity="0.48"/>'
                . '<path d="M68 24 Q84 7 100 24 M100 24 Q115 4 130 24 M130 24 Q145 4 160 24 M160 24 Q176 7 192 24" stroke-width="1.35"/>'
                . '<path d="M68 24 H192" opacity="0.6"/>'
                . '<circle cx="130" cy="10" r="2.2" fill="currentColor" stroke="none" opacity="0.78"/>',

            // 19: Trái tim đôi & nhành mảnh Tinh khôi
            'tinh-khoi' => '<path d="M18 17 H102 M158 17 H242" opacity="0.4"/>'
                . '<path d="M130 25.5 C130 25.5 119 18.8 119 12.6 C119 9.5 121.6 7.4 124.5 7.4 C126.7 7.4 128.8 8.7 130 10.6 C131.2 8.7 133.3 7.4 135.5 7.4 C138.4 7.4 141 9.5 141 12.6 C141 18.8 130 25.5 130 25.5 Z" stroke-width="1.3"/>'
                . '<circle cx="108" cy="17" r="1.6" fill="currentColor" stroke="none" opacity="0.6"/>'
                . '<circle cx="152" cy="17" r="1.6" fill="currentColor" stroke="none" opacity="0.6"/>',

            // 20: Khắc gỗ dân gian Đông Hồ sắc nét
            'dong-ho' => '<path d="M14 17 H94 M166 17 H246" stroke-width="1.8"/>'
                . '<path d="M36 12 H88 M172 12 H224 M36 22 H88 M172 22 H224" opacity="0.45"/>'
                . '<polygon points="130,4 144,17 130,30 116,17" fill="currentColor" stroke="none"/>'
                . '<polygon points="130,10 137,17 130,24 123,17" fill="#f5ecd7" stroke="none"/>'
                . '<circle cx="104" cy="17" r="3" fill="currentColor" stroke="none"/>'
                . '<circle cx="156" cy="17" r="3" fill="currentColor" stroke="none"/>',

            // 21: Quạt tia mặt trời Art Deco Gatsby
            'gatsby' => '<path d="M10 25 H88 M172 25 H250" opacity="0.55"/>'
                . '<path d="M24 21 H84 M176 21 H236" opacity="0.32"/>'
                . '<path d="M98 25 A32 21 0 0 1 162 25 Z" stroke-width="1.3"/>'
                . '<path d="M130 25 V4 M130 25 L112 8 M130 25 L148 8 M130 25 L103 16 M130 25 L157 16" opacity="0.78"/>'
                . '<polygon points="130,19 135,25 130,31 125,25" fill="currentColor" stroke="none"/>',

            // 22: Đám mây cát tường & ấn Cung đình
            'cung-dinh' => '<path d="M12 17 H84 M176 17 H248" opacity="0.52"/>'
                . '<path d="M52 13 H78 V21 H52 M208 13 H182 V21 H208" opacity="0.48"/>'
                . '<path d="M98 22 C100 12, 112 11, 116 17 C119 8, 141 8, 144 17 C148 11, 160 12, 162 22 Z" stroke-width="1.3"/>'
                . '<circle cx="130" cy="17" r="3.2" fill="currentColor" stroke="none"/>',

            // 23: Chuỗi ngọc trai tỏa sáng
            'ngoc-trai' => '<path d="M28 17 H232" opacity="0.22"/>'
                . '<circle cx="64" cy="17" r="2" fill="currentColor" opacity="0.32" stroke="none"/>'
                . '<circle cx="78" cy="17" r="2.6" fill="currentColor" opacity="0.46" stroke="none"/>'
                . '<circle cx="94" cy="17" r="3.4" fill="currentColor" opacity="0.62" stroke="none"/>'
                . '<circle cx="111" cy="17" r="4.2" fill="currentColor" opacity="0.78" stroke="none"/>'
                . '<circle cx="130" cy="17" r="6.8" fill="currentColor" opacity="0.9" stroke="none"/>'
                . '<circle cx="149" cy="17" r="4.2" fill="currentColor" opacity="0.78" stroke="none"/>'
                . '<circle cx="166" cy="17" r="3.4" fill="currentColor" opacity="0.62" stroke="none"/>'
                . '<circle cx="182" cy="17" r="2.6" fill="currentColor" opacity="0.46" stroke="none"/>'
                . '<circle cx="196" cy="17" r="2" fill="currentColor" opacity="0.32" stroke="none"/>',

            // 25: Sóng dấu bưu điện & nhánh oải hương Provence
            'provence' => '<path d="M14 13 Q30 7 46 13 T78 13 T104 13 M14 21 Q30 15 46 21 T78 21 T104 21" opacity="0.52"/>'
                . '<path d="M156 13 Q172 7 188 13 T220 13 T246 13 M156 21 Q172 15 188 21 T220 21 T246 21" opacity="0.52"/>'
                . '<circle cx="130" cy="17" r="10" stroke-dasharray="2.4 2.4" stroke-width="1.2"/>'
                . '<circle cx="130" cy="17" r="6" opacity="0.55"/>'
                . '<circle cx="130" cy="17" r="2.5" fill="currentColor" stroke="none"/>',

            // 26: Nét bút thư pháp & ấn triện đỏ Thiền Wabi-Sabi
            'thien' => '<path d="M30 18 C82 12, 178 12, 230 18 C178 21, 82 21, 30 18 Z" fill="currentColor" opacity="0.72" stroke="none"/>'
                . '<rect x="124" y="10" width="12" height="12" rx="1.5" fill="#c63b2b" stroke="none"/>'
                . '<path d="M127 13 H133 M130 13 V19" stroke="#fbf8f1" stroke-width="1.1"/>',

            // 27: Đóa hồng nhung & lá cổ điển
            'hong-nhung' => '<path d="M12 17 H92 M168 17 H248" opacity="0.48"/>'
                . '<path d="M114 17 C106 11, 98 12, 94 17 C100 22, 108 21, 114 17 Z" fill="currentColor" stroke="none" opacity="0.52"/>'
                . '<path d="M146 17 C154 11, 162 12, 166 17 C160 22, 152 21, 146 17 Z" fill="currentColor" stroke="none" opacity="0.52"/>'
                . '<circle cx="130" cy="17" r="9" stroke-width="1.3"/>'
                . '<path d="M125 17 C125 13.5, 131 12.5, 134 15.5 C135.5 18.5, 131.5 22, 127.5 20.5 C125 19.5, 125.5 16, 129.5 15.6" stroke-width="1.2"/>',

            // 28: Tinh thể pha lê đa diện
            'pha-le' => '<path d="M14 17 H98 M162 17 H246" opacity="0.42"/>'
                . '<polygon points="130,3 141,17 130,31 119,17" stroke-width="1.25"/>'
                . '<polygon points="130,9 135.5,17 130,25 124.5,17" fill="currentColor" opacity="0.45" stroke="none"/>'
                . '<polygon points="108,12 113,17 108,22 103,17" opacity="0.7"/>'
                . '<polygon points="152,12 157,17 152,22 147,17" opacity="0.7"/>',

            // 29: Đường Meander Hy Lạp Santorini
            'santorini' => '<path d="M14 23 H246 M14 11 H246" opacity="0.38"/>'
                . '<path d="M52 23 V13 H66 V20 H59 V16 M78 23 V13 H92 V20 H85 V16 M104 23 V13 H118 V20 H111 V16 M142 23 V13 H156 V20 H149 V16 M168 23 V13 H182 V20 H175 V16 M194 23 V13 H208 V20 H201 V16" stroke-width="1.35"/>'
                . '<polygon points="130,11 136,17 130,23 124,17" fill="currentColor" stroke="none"/>',

            // 30: Mắt lông công hoàng gia Lục bảo
            'luc-bao' => '<path d="M12 18 Q58 8 98 18 M248 18 Q202 8 162 18" opacity="0.55"/>'
                . '<path d="M46 21 Q76 15 102 20 M214 21 Q184 15 158 20" opacity="0.35"/>'
                . '<path d="M130 3 C119 12, 119 25, 130 30 C141 25, 141 12, 130 3 Z" stroke-width="1.3"/>'
                . '<path d="M130 8 C124 14, 124 22, 130 25 C136 22, 136 14, 130 8 Z" opacity="0.58"/>'
                . '<circle cx="130" cy="17.5" r="4.2" fill="currentColor" stroke="none"/>',

            default => '<path d="M10 17 H94 M166 17 H250" opacity="0.45"/>'
                . '<polygon points="130,5 141,17 130,29 119,17"/>'
                . '<circle cx="130" cy="17" r="3" fill="currentColor" stroke="none"/>',
        };

        return '<svg class="section-ornament section-ornament--' . htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') . '" viewBox="0 0 260 34" width="236" height="30" fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . $inner
            . '</svg>';
    }

    /**
     * Trả về 4 họa tiết góc SVG đặc trưng theo từng họ chủ đề cho các khung thẻ nội dung.
     */
    public static function cornerFiligree(string $theme): string
    {
        $family = self::family($theme);

        $svgBody = match ($family) {
            'royal' => '<path d="M3 33 V10 C3 6 6 3 10 3 H33" stroke-width="1.35"/>'
                . '<path d="M8 25 C8 14 14 8 25 8" stroke-width="1.1" opacity="0.78"/>'
                . '<path d="M9 9 C14 11 16 14 14 19 C10 17 8 14 9 9 Z" fill="currentColor" stroke="none" opacity="0.5"/>'
                . '<polygon points="18,18 21,15 24,18 21,21" fill="currentColor" stroke="none" opacity="0.75"/>',

            'heritage' => '<path d="M3 33 V3 H33" stroke-width="1.5"/>'
                . '<path d="M3 15 H15 V3 M9 25 V9 H25" stroke-width="1.1" opacity="0.82"/>'
                . '<rect x="13" y="13" width="5" height="5" stroke-width="1.1" opacity="0.75"/>',

            'poetic' => '<path d="M4 32 C4 14 14 4 32 4" stroke-width="1.25"/>'
                . '<path d="M12 24 C10 16 14 12 22 12 C18 16 16 20 12 24 Z" fill="currentColor" stroke="none" opacity="0.58"/>'
                . '<circle cx="9" cy="9" r="2.2" fill="currentColor" stroke="none" opacity="0.78"/>'
                . '<circle cx="24" cy="7" r="1.4" fill="currentColor" stroke="none" opacity="0.55"/>'
                . '<circle cx="7" cy="24" r="1.4" fill="currentColor" stroke="none" opacity="0.55"/>',

            'coastal' => '<path d="M3 32 V5 H32" stroke-width="1.25"/>'
                . '<path d="M8 26 V10 H26 M14 20 V14 H20" stroke-width="1.1" opacity="0.75"/>'
                . '<circle cx="17" cy="17" r="1.8" fill="currentColor" stroke="none"/>',

            'scrapbook' => '<path d="M4 31 V12 C4 7.5 7.5 4 12 4 H31" stroke-width="1.2" stroke-dasharray="3 3"/>'
                . '<circle cx="12" cy="12" r="3" fill="currentColor" stroke="none" opacity="0.55"/>'
                . '<circle cx="18" cy="9" r="1.6" fill="currentColor" stroke="none" opacity="0.45"/>'
                . '<circle cx="9" cy="18" r="1.6" fill="currentColor" stroke="none" opacity="0.45"/>',

            'cinema' => '<path d="M3 28 V3 H28" stroke-width="1.6"/>'
                . '<path d="M9 22 V9 H22" stroke-width="1" opacity="0.65"/>'
                . '<rect x="13" y="13" width="4" height="4" fill="currentColor" stroke="none" opacity="0.75"/>',

            'crystal' => '<path d="M4 32 L4 11 L11 4 L32 4" stroke-width="1.2"/>'
                . '<polygon points="14,9 19,14 14,19 9,14" stroke-width="1" opacity="0.75"/>'
                . '<circle cx="14" cy="14" r="1.8" fill="currentColor" stroke="none"/>',

            'boho' => '<path d="M4 32 V14 A10 10 0 0 1 14 4 H32" stroke-width="1.3"/>'
                . '<path d="M10 24 A14 14 0 0 1 24 10" stroke-width="1.1" opacity="0.68"/>'
                . '<circle cx="12" cy="12" r="2.2" fill="currentColor" stroke="none" opacity="0.78"/>',

            'postcard' => '<path d="M4 32 V4 H32" stroke-width="1.25" stroke-dasharray="2 3"/>'
                . '<circle cx="13" cy="13" r="5" stroke-width="1" opacity="0.65"/>'
                . '<circle cx="13" cy="13" r="1.8" fill="currentColor" stroke="none"/>',

            default => '<path d="M4 30 V4 H30" stroke-width="1.15"/>'
                . '<path d="M10 22 V10 H22" stroke-width="0.9" opacity="0.55"/>'
                . '<circle cx="10" cy="10" r="1.8" fill="currentColor" stroke="none"/>',
        };

        return '<svg viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . $svgBody
            . '</svg>';
    }
}
