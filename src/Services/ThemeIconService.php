<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Cung cấp biểu tượng logo vector SVG đặc trưng tương ứng với tên gọi của từng mẫu giao diện (01–30).
 */
final class ThemeIconService
{
    /**
     * Trả về chuỗi SVG 24x24 nét mảnh rõ ràng phù hợp tên gọi của chủ đề.
     */
    public static function svg(string $themeKey): string
    {
        $paths = match ($themeKey) {
            // 01. Bạc hà — đôi lá bạc hà có gân lá
            'bac-ha' => '<path d="M5 19 C5 11, 11 5, 19 5 C19 13, 13 19, 5 19 Z"/><path d="M5 19 L14 10"/><path d="M10 14 L10 10.5 M10 14 L13.5 14"/>',

            // 02. Oải hương — nhành hoa oải hương
            'oai-huong' => '<path d="M12 20 V6"/><ellipse cx="12" cy="5.2" rx="1.6" ry="2.2" fill="currentColor" stroke="none"/><ellipse cx="9.2" cy="8.5" rx="1.6" ry="1.9" fill="currentColor" stroke="none"/><ellipse cx="14.8" cy="8.5" rx="1.6" ry="1.9" fill="currentColor" stroke="none"/><ellipse cx="9.2" cy="12.5" rx="1.6" ry="1.9" fill="currentColor" stroke="none"/><ellipse cx="14.8" cy="12.5" rx="1.6" ry="1.9" fill="currentColor" stroke="none"/><path d="M12 16.5 L8.5 19 M12 16.5 L15.5 19"/>',

            // 03. Hoàng hôn — mặt trời lặn trên đường chân trời
            'hoang-hon' => '<path d="M3 16 H21 M6 19 H18"/><path d="M7 16 A5 5 0 0 1 17 16"/><path d="M12 5 V8 M6.5 8.5 L8.3 10.3 M17.5 8.5 L15.7 10.3"/>',

            // 04. Hoài cổ — khung máy ảnh phim cổ điển
            'hoai-co' => '<rect x="3.5" y="7" width="17" height="12" rx="2.2"/><path d="M8 7 L9.5 4.8 H14.5 L16 7"/><circle cx="12" cy="13" r="3.2"/><circle cx="17.2" cy="10" r="0.8" fill="currentColor" stroke="none"/>',

            // 05. Hoàng kim — vương miện / viên kim cương ánh kim
            'hoang-kim' => '<path d="M4 17.5 L5.5 8.5 L9.5 12 L12 6.5 L14.5 12 L18.5 8.5 L20 17.5 Z"/><path d="M5 19.5 H19"/>',

            // 06. Song hỷ — chữ Song Hỷ cách điệu hình học truyền thống
            'song-hy' => '<path d="M6.5 5 V19 M17.5 5 V19 M4 8.5 H10 M14 8.5 H20 M4 12 H20 M6.5 15.5 H10 V18.5 H6.5 Z M14 15.5 H17.5 V18.5 H14 Z"/>',

            // 07. Tạp chí — bố cục trang bìa ấn phẩm biên tập
            'tap-chi' => '<rect x="4.5" y="3.5" width="15" height="17" rx="1.5"/><path d="M7.5 7.5 H16.5 M7.5 11 H11.5 V16.5 H7.5 Z M13.5 11 H16.5 M13.5 13.8 H16.5 M13.5 16.5 H16.5"/>',

            // 08. Vườn hoa — bông hoa năm cánh nở rộ
            'vuon-hoa' => '<circle cx="12" cy="12" r="2.2"/><path d="M12 9.6 C10 6.5, 10.8 4, 12 4 C13.2 4, 14 6.5, 12 9.6 Z M14.3 11.2 C17 9.4, 19.6 10.4, 19.5 11.8 C19.4 13.1, 16.8 13.4, 14.3 11.2 Z M13.4 13.9 C15.8 16.2, 15.2 19, 14 19.4 C12.8 19.8, 11.8 17.3, 13.4 13.9 Z M10.6 13.9 C8.2 16.2, 8.8 19, 10 19.4 C11.2 19.8, 12.2 17.3, 10.6 13.9 Z M9.7 11.2 C7 9.4, 4.4 10.4, 4.5 11.8 C4.6 13.1, 7.2 13.4, 9.7 11.2 Z"/>',

            // 09. Đêm sao — trăng lưỡi liềm và ngôi sao 4 cánh
            'dem-sao' => '<path d="M14.8 5.2 A6.8 6.8 0 1 0 18.8 15.4 A5.4 5.4 0 1 1 14.8 5.2 Z"/><path d="M17.5 5 L18.2 7 L20.2 7.7 L18.2 8.4 L17.5 10.4 L16.8 8.4 L14.8 7.7 L16.8 7 Z" fill="currentColor" stroke="none"/>',

            // 10. Đất nung — cầu vồng Boho 3 dải trên mặt trời
            'dat-nung' => '<path d="M4 17 A8 8 0 0 1 20 17"/><path d="M7 17 A5 5 0 0 1 17 17"/><path d="M10 17 A2 2 0 0 1 14 17"/><path d="M4 19.5 H20"/>',

            // 11. Sen hồng — đóa sen Việt Nam 3 lớp cánh
            'sen-hong' => '<path d="M12 5 C14.5 9, 14.5 13.5, 12 17 C9.5 13.5, 9.5 9, 12 5 Z"/><path d="M12 17 C8.2 15.5, 6 12, 6.2 8.5 C9.2 10, 11 13, 12 17 Z"/><path d="M12 17 C15.8 15.5, 18 12, 17.8 8.5 C14.8 10, 13 13, 12 17 Z"/><path d="M5 19 C8.5 17.8, 15.5 17.8, 19 19"/>',

            // 12. Mai đào — cành hoa mai đào ngày xuân
            'mai-dao' => '<path d="M4 18 C8.5 15.5, 13.5 12, 19.5 6.5"/><circle cx="11.5" cy="11.5" r="2.6"/><circle cx="16.5" cy="8.5" r="2"/><circle cx="8" cy="15.5" r="1.8"/><circle cx="11.5" cy="11.5" r="0.7" fill="currentColor" stroke="none"/>',

            // 13. Phố Hội — đèn lồng Hội An có tua rua
            'pho-hoi' => '<path d="M12 3 V5.2 M9.5 5.2 H14.5 M9.5 16.8 H14.5"/><ellipse cx="12" cy="11" rx="5.5" ry="5.8"/><ellipse cx="12" cy="11" rx="2.4" ry="5.8"/><path d="M12 16.8 V21 M10.2 17 V19.8 M13.8 17 V19.8"/>',

            // 14. Men lam — bình gốm sứ Bát Tràng
            'men-lam' => '<path d="M9.5 4.5 H14.5 L13.6 7.5 C16.6 9.5, 17.5 13.5, 15.8 17.2 L14.5 19.5 H9.5 L8.2 17.2 C6.5 13.5, 7.4 9.5, 10.4 7.5 Z"/><path d="M8.4 12.5 Q10.2 11 12 12.5 T15.6 12.5 M8.8 16 H15.2"/>',

            // 15. Đồng quê — thân tre và lá tre vươn cao
            'dong-que' => '<path d="M11 20 V4 M9.5 9.5 H12.5 M9.5 15 H12.5"/><path d="M11 8 C14.5 6.5, 17.5 7.2, 19 9 C16 9.6, 13.2 9.4, 11 8 Z"/><path d="M11 13.2 C7.5 11.6, 5 12.4, 4 14.2 C6.8 14.8, 9 14.4, 11 13.2 Z"/><path d="M11 16.2 C14.2 14.8, 16.8 15.4, 18.2 17 C15.4 17.6, 13 17.4, 11 16.2 Z"/>',

            // 16. Hoa sữa — chùm hoa sữa sao trắng trên cành
            'hoa-sua' => '<path d="M5 19 C9 15, 12 12.5, 15 9.5"/><circle cx="15" cy="7.5" r="2.2"/><circle cx="11.5" cy="9" r="2"/><circle cx="17.2" cy="11.2" r="2"/><circle cx="13.5" cy="12.8" r="1.8"/><path d="M7.5 16.5 C6 14, 6.2 12, 8 11.2 C9 13, 8.8 15, 7.5 16.5 Z"/>',

            // 17. Biển xanh — sóng biển uốn lượn kèm vầng dương
            'bien-xanh' => '<circle cx="15.5" cy="7.5" r="2.5"/><path d="M3.5 14.5 Q6.5 11.5 9.5 14.5 T15.5 14.5 T20.5 14.5"/><path d="M3.5 18.2 Q6.5 15.5 9.5 18.2 T15.5 18.2 T20.5 18.2"/>',

            // 18. Tím Huế — nhịp cầu Trường Tiền soi bóng
            'tim-hue' => '<path d="M3 14.5 H21"/><path d="M4 14.5 Q8 7.5 12 14.5 Q16 7.5 20 14.5"/><path d="M8 10.8 V14.5 M16 10.8 V14.5 M5 17.8 H19 M7.5 20 H16.5"/>',

            // 19. Tinh khôi — trái tim tối giản tinh khiết kèm điểm sáng
            'tinh-khoi' => '<path d="M12 19 C12 19 4.5 14.2 4.5 9.2 C4.5 6.6 6.5 5 8.8 5 C10.3 5 11.4 5.9 12 7.1 C12.6 5.9 13.7 5 15.2 5 C17.5 5 19.5 6.6 19.5 9.2 C19.5 14.2 12 19 12 19 Z"/>',

            // 20. Đông Hồ — cá chép dân gian và sóng nước
            'dong-ho' => '<path d="M4.5 11.5 C7.5 7, 13.5 7, 16.8 11.5 C13.5 16, 7.5 16, 4.5 11.5 Z"/><path d="M16.5 11.5 L20 8.5 V14.5 Z"/><circle cx="8" cy="11" r="0.9" fill="currentColor" stroke="none"/><path d="M4 18 Q8 16.5 12 18 T20 18"/>',

            // 21. Gatsby — quạt tia nắng Art Deco hình học
            'gatsby' => '<path d="M3.5 17.5 A8.5 8.5 0 0 1 20.5 17.5 Z"/><path d="M7.5 17.5 A4.5 4.5 0 0 1 16.5 17.5"/><path d="M12 17.5 V9 M12 17.5 L7.2 10.6 M12 17.5 L16.8 10.6 M12 17.5 L4.8 13.8 M12 17.5 L19.2 13.8"/>',

            // 22. Cung đình — mái cổng tam quan hoàng cung
            'cung-dinh' => '<path d="M3.5 10.5 Q7 8.5 9 6 H15 Q17 8.5 20.5 10.5 Z"/><path d="M6.5 10.5 V19 M17.5 10.5 V19 M10 19 V14 A2 2 0 0 1 14 14 V19 M4.5 19 H19.5"/>',

            // 23. Ngọc trai — viên ngọc trai lấp lánh trên vỏ sò
            'ngoc-trai' => '<circle cx="12" cy="11.5" r="3.4"/><path d="M4.5 15.5 C5 10, 8 6.5, 12 6.5 C16 6.5, 19 10, 19.5 15.5"/><path d="M6 17.5 Q12 20.5 18 17.5"/>',

            // 24. Điện ảnh — thước phim 35mm cổ điển
            'dien-anh' => '<rect x="4" y="5" width="16" height="14" rx="1.8"/><path d="M8 5 V19 M16 5 V19 M4 9 H8 M4 15 H8 M16 9 H20 M16 15 H20 M10.8 10 L14.4 12 L10.8 14 Z"/>',

            // 25. Provence — con tem bưu chính viền thư
            'provence' => '<rect x="4.5" y="5.5" width="15" height="13" rx="1.5" stroke-dasharray="2.5 1.4"/><path d="M7.5 9.5 L12 13 L16.5 9.5"/><path d="M7.5 15.2 H16.5"/>',

            // 26. Thiền — vòng tròn mực Enso và ấn triện vuông
            'thien' => '<path d="M16.2 6.6 A7 7 0 1 0 18.6 13.5" stroke-width="2.1"/><rect x="15.4" y="15.4" width="3.6" height="3.6" rx="0.5" fill="currentColor" stroke="none"/>',

            // 27. Hồng nhung — đóa hoa hồng xoắn cánh
            'hong-nhung' => '<circle cx="12" cy="10" r="5"/><path d="M10.2 10 C10.2 8.6, 12.2 8, 13.2 9.2 C14.2 10.4, 12.6 12.2, 11 11.8 C9.6 11.4, 9.6 9.6, 11 9.3"/><path d="M12 15 V20 M12 17.5 L8.5 16.5 M12 17.5 L15.5 16.5"/>',

            // 28. Pha lê — khối lăng kính pha lê kim cương
            'pha-le' => '<polygon points="12,3.5 19,10 12,20.5 5,10"/><path d="M5 10 H19 M12 3.5 L9 10 L12 20.5 M12 3.5 L15 10 L12 20.5"/>',

            // 29. Santorini — mái vòm nhà thờ xanh Địa Trung Hải
            'santorini' => '<path d="M12 4 V7 M10.5 5.4 H13.5"/><path d="M7 12 A5 5 0 0 1 17 12 Z"/><path d="M5 12 H19 V19.5 H5 Z"/><path d="M10.2 19.5 V15.8 A1.8 1.8 0 0 1 13.8 15.8 V19.5"/>',

            // 30. Lục bảo — viên ngọc lục bảo giác cắt chữ nhật hoàng gia
            'luc-bao' => '<polygon points="8.5,4 15.5,4 19,7.5 19,16.5 15.5,20 8.5,20 5,16.5 5,7.5"/><polygon points="10,7 14,7 16,9 16,15 14,17 10,17 8,15 8,9"/><path d="M8.5 4 L10 7 M15.5 4 L14 7 M19 7.5 L16 9 M19 16.5 L16 15 M15.5 20 L14 17 M8.5 20 L10 17 M5 16.5 L8 15 M5 7.5 L8 9"/>',

            default => '<polygon points="12,4 19,12 12,20 5,12"/><circle cx="12" cy="12" r="2"/>',
        };

        return '<svg class="theme-swatch-logo" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . $paths
            . '</svg>';
    }

    /**
     * Chọn màu nét logo tương phản cao trên nền màu chủ đạo của từng chủ đề.
     */
    public static function iconColor(string $themeKey): string
    {
        return match ($themeKey) {
            'dem-sao', 'gatsby' => '#18140e',
            default => '#ffffff',
        };
    }
}
