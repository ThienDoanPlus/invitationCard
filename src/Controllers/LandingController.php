<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;

/**
 * Điều khiển trang chủ giới thiệu sản phẩm (40 mẫu giao diện & thiệp VIP, cẩm nang cưới, hỏi đáp) theo chuẩn thiệp cưới hiện đại.
 */
final class LandingController extends Controller
{
    /** @var array<string, array{title: string, excerpt: string, category: string, read_time: string, image: string, sections: array<int, array{heading: string, body: string}>}> */
    private const GUIDES = [
        'kinh-nghiem-cuoi' => [
            'title' => 'Kinh nghiệm cưới cho cô dâu và chú rể: cẩm nang từ A đến Z',
            'excerpt' => 'Bài tổng hợp: ngân sách, khách mời, nhà hàng, ngày cưới, cưới xa và các mốc chuẩn bị quan trọng.',
            'category' => 'Tổng hợp',
            'read_time' => '6 phút đọc',
            'image' => 'assets/img/landing/guide-kinh-nghiem.jpg',
            'sections' => [
                ['heading' => '1. Chốt ngân sách và mốc thời gian trước 6 tháng', 'body' => 'Phân bổ ngân sách rõ theo nhóm lớn: tiệc cưới (50-60%), chụp ảnh & trang phục (15%), lễ gia tiên (10%), thiệp & trang trí (10%) và quỹ dự phòng (10-15%). Bạn có thể theo dõi từng hạng mục ngay tại mục Kế hoạch & Ngân sách trong trang quản trị.'],
                ['heading' => '2. Lập danh sách khách mời và gửi thiệp sớm 3-4 tuần', 'body' => 'Phân chia khách mời theo Nhà trai, Nhà gái và nhóm bạn chung. Tạo link thiệp cá nhân hóa kèm tính năng xác nhận tham dự (RSVP) để chốt số mâm chính xác, tránh dư hoặc thiếu bàn.'],
                ['heading' => '3. Chuẩn bị kịch bản ngày lễ và phân công đầu mối', 'body' => 'Chỉ định một người thân phụ trách điều phối đội lễ tân, một người kiểm tra âm thanh và trình chiếu ảnh trực tiếp tại sảnh để cô dâu chú rể tập trung tận hưởng ngày vui.'],
            ],
        ],
        'mung-cuoi-chuyen-khoan' => [
            'title' => 'Mừng cưới chuyển khoản ghi gì cho lịch sự? Mẫu nội dung và lưu ý',
            'excerpt' => 'Cách đặt mã VietQR tế nhị trên thiệp cưới online, mẫu nội dung chuyển khoản chuẩn mực và thời điểm gửi hợp lý.',
            'category' => 'Phép lịch sự',
            'read_time' => '4 phút đọc',
            'image' => 'assets/img/landing/guide-chuyen-khoan.jpg',
            'sections' => [
                ['heading' => '1. Cách chủ nhà đặt Hộp mừng cưới thật tinh tế', 'body' => 'Đặt mục Hộp mừng cưới ở phần cuối trang cưới, đi kèm lời nhắn nhã nhặn nhấn mạnh sự hiện diện của khách mới là món quà lớn nhất. Có thể ẩn/hiện khối này bất cứ lúc nào trong trình chỉnh sửa.'],
                ['heading' => '2. Mẫu nội dung chuyển khoản ngắn gọn, rõ người gửi', 'body' => 'Gợi ý: "Minh Anh chuc mung hanh phuc hai ban", "Gia dinh anh Nam chuc tram nam hanh phuc", "Team Marketing chuc mung le cuoi". Nên ghi rõ tên để gia chủ dễ cảm ơn sau tiệc.'],
            ],
        ],
        'xem-ngay-cuoi' => [
            'title' => 'Cách chọn ngày cưới theo quan niệm dân gian và thực tế',
            'excerpt' => 'Tìm hiểu cách kết hợp ngày hoàng đạo, lịch Âm dương với lịch rảnh cuối tuần của hai bên gia đình và khách mời.',
            'category' => 'Phong tục',
            'read_time' => '5 phút đọc',
            'image' => 'assets/img/landing/guide-ngay-cuoi.jpg',
            'sections' => [
                ['heading' => '1. Kết hợp ngày đẹp Âm lịch và cuối tuần thuận tiện', 'body' => 'Ưu tiên các ngày thứ Bảy hoặc Chủ nhật rơi vào ngày tốt theo lịch Âm để khách mời ở xa dễ sắp xếp di chuyển. Hệ thống tự động quy đổi ngày Dương lịch sang ngày Âm lịch Can Chi chính xác khi bạn nhập ngày cưới.'],
                ['heading' => '2. Lưu ý thời tiết và mùa cao điểm nhà hàng', 'body' => 'Đặt sảnh tiệc trước 4-6 tháng nếu cưới vào mùa cao điểm (tháng 10 đến tháng 12 Dương lịch) để có vị trí sảnh đẹp và chi phí hợp lý.'],
            ],
        ],
        'tien-mung-cuoi-bao-nhieu' => [
            'title' => 'Tiền mừng cưới bao nhiêu là hợp? Mừng qua QR có được không?',
            'excerpt' => 'Cách cân nhắc mức mừng phù hợp mối quan hệ, địa điểm tổ chức và những trường hợp nên gửi mừng qua mã VietQR.',
            'category' => 'Phép lịch sự',
            'read_time' => '4 phút đọc',
            'image' => 'assets/img/landing/guide-tien-mung.jpg',
            'sections' => [
                ['heading' => '1. Cân nhắc theo mức độ thân thiết và hình thức tiệc', 'body' => 'Mức mừng phổ biến dao động theo mức độ gần gũi (đồng nghiệp, bạn thân, họ hàng) và địa điểm tổ chức (tư gia, nhà hàng hay khách sạn). Quan trọng nhất vẫn là tấm lòng và lời chúc chân thành.'],
                ['heading' => '2. Khi nào nên mừng qua VietQR', 'body' => 'Mừng cưới qua mã VietQR đặc biệt thuận tiện khi bạn ở xa không thể đến dự trực tiếp hoặc đi tiệc cùng nhóm bạn muốn gửi lời chúc kèm chuyển khoản nhanh, an toàn và không sợ thất lạc phong bì.'],
            ],
        ],
        'loi-chuc-dam-cuoi-hay' => [
            'title' => 'Lời chúc đám cưới hay: 40 mẫu cho phong bì, tin nhắn và sổ lưu bút',
            'excerpt' => 'Tuyển tập lời chúc trang trọng, lãng mạn, ấm áp chia theo từng mối quan hệ để gửi ngay trên sổ lời chúc trực tuyến.',
            'category' => 'Lời chúc',
            'read_time' => '5 phút đọc',
            'image' => 'assets/img/landing/guide-loi-chuc.jpg',
            'sections' => [
                ['heading' => '1. Lời chúc trang trọng dành cho người thân, đồng nghiệp', 'body' => 'Chúc hai bạn trăm năm hạnh phúc, thuận vợ thuận chồng, cùng nhau xây dựng một mái ấm bình an và viên mãn.'],
                ['heading' => '2. Lời chúc thân mật dành cho bạn thân', 'body' => 'Chúc đôi bạn trẻ luôn giữ được nụ cười như hôm nay, cùng nhau đi qua mọi chặng đường và sớm đón thêm thành viên mới thật đáng yêu.'],
            ],
        ],
        'danh-sach-khach-moi-dam-cuoi' => [
            'title' => 'Lên danh sách khách mời đám cưới: chia hai nhà, nhóm A/B và ước số bàn',
            'excerpt' => 'Hướng dẫn phân loại khách mời, cài giới hạn số người đi kèm và ước lượng số bàn chính xác từ dữ liệu RSVP.',
            'category' => 'Lập kế hoạch',
            'read_time' => '5 phút đọc',
            'image' => 'assets/img/landing/guide-khach-moi.jpg',
            'sections' => [
                ['heading' => '1. Chia nhóm khách mời rõ ràng theo hai họ', 'body' => 'Phân nhóm theo Họ hàng, Bạn bè, Đồng nghiệp và Đối tác cho cả Nhà trai và Nhà gái. Với công cụ nhập hàng loạt, bạn có thể dán toàn bộ danh sách để hệ thống tự sinh link mời riêng cho từng người.'],
                ['heading' => '2. Dự báo số mâm tiệc và sắp xếp sơ đồ bàn', 'body' => 'Theo dõi tỷ lệ mở thiệp và số người xác nhận tham dự theo thời gian thực trên trang Tổng quan, sau đó phân bổ trực tiếp vào từng bàn tiệc và xuất tệp Excel (.xlsx) bàn giao cho nhà hàng.'],
            ],
        ],
    ];

    public function index(): void
    {
        if ($this->app->activeTenant() !== null && $this->app->tenantViaSubdomain()) {
            (new HomeController($this->request))->index();
            return;
        }

        $themes = $this->app->config('themes', []);
        $cardStyles = $this->app->config('card_styles', []);

        // Xây dựng danh sách đầy đủ 40 mục: 01-30 giao diện + 31-40 thiệp VIP bản online
        $showcaseItems = [];
        $idx = 1;
        $langParam = '&lang=' . rawurlencode($this->lang->code());
        foreach ($themes as $key => $info) {
            $num = str_pad((string) ($info['num'] ?? $idx), 2, '0', STR_PAD_LEFT);
            $showcaseItems[] = [
                'num' => $num,
                'type' => 'theme',
                'key' => $key,
                'name' => (string) $info['name'],
                'badge' => (string) ($info['badge'] ?? ''),
                'accent' => (string) ($info['accent'] ?? '#A8823A'),
                'bg' => (string) ($info['bg'] ?? '#FBF8F1'),
                'description' => (string) ($info['description'] ?? ''),
                'demo_slug' => 'demo-' . $key,
                'preview_url' => '/thiep-cuoi?theme=' . rawurlencode($key) . '&xem=khach&no_card=1' . $langParam,
                'open_url' => '/thiep-cuoi?theme=' . rawurlencode($key) . '&xem=khach' . $langParam,
            ];
            $idx++;
        }

        $vipCardThemeMap = [
            'art-deco-gala' => ['num' => '31', 'theme' => 'gatsby', 'accent' => '#D8B666', 'bg' => '#12100D', 'desc' => 'Thiệp Art Deco đen vàng kim với ảnh bát giác tỏa tia mặt trời và họa tiết góc hình học.'],
            'lacquer-silk' => ['num' => '32', 'theme' => 'cung-dinh', 'accent' => '#1B3D7A', 'bg' => '#16336D', 'desc' => 'Chiếu chỉ cung đình cuộn trục gỗ đỏ đầu vàng trên nền mây xanh lam và hoa văn hồi văn.'],
            'pearl-box' => ['num' => '33', 'theme' => 'ngoc-trai', 'accent' => '#9C8C8A', 'bg' => '#EBE8E2', 'desc' => 'Thiệp trắng xà cừ tối giản với chuỗi ngọc trai rủ mềm ở đỉnh và huy chương chữ lồng viền hạt châu.'],
            'cinema-ticket' => ['num' => '34', 'theme' => 'dien-anh', 'accent' => '#D4AF64', 'bg' => '#0E0C09', 'desc' => 'Vé công chiếu điện ảnh viền lỗ cuộn phim 35mm hai cạnh kèm biểu tượng cuộn phim cổ điển.'],
            'provence-postcard' => ['num' => '35', 'theme' => 'provence', 'accent' => '#49619B', 'bg' => '#EFE9DD', 'desc' => 'Bưu thiếp viền sọc đỏ-xanh Par Avion, tem ảnh răng cưa và dấu bưu điện ngày cưới kiểu Pháp.'],
            'zen-letter' => ['num' => '36', 'theme' => 'thien', 'accent' => '#C63B2B', 'bg' => '#EEE9DE', 'desc' => 'Thư thiền trên giấy thủ công với vòng tròn mực Enso ôm ảnh, ấn triện đỏ vuông và nhánh anh đào.'],
            'velvet-rose-box' => ['num' => '37', 'theme' => 'hong-nhung', 'accent' => '#8A1A32', 'bg' => '#5D0F21', 'desc' => 'Thiệp nhung đỏ rượu vang sang trọng với khung ảnh bầu dục viền vàng đính đôi hoa hồng nhung.'],
            'glass-frost' => ['num' => '38', 'theme' => 'pha-le', 'accent' => '#2D556B', 'bg' => '#F2F7FB', 'desc' => 'Tấm thiệp kính mờ pha lê ánh ngũ sắc đính đinh tán bạc và khung ảnh cửa vòm trong trẻo.'],
            'mediterranean-arch' => ['num' => '39', 'theme' => 'santorini', 'accent' => '#1D4E9E', 'bg' => '#D8ECF7', 'desc' => 'Thiệp cửa sổ vòm Santorini mở hai cánh chớp xanh coban kèm cành hoa giấy hồng rực rỡ.'],
            'emerald-box' => ['num' => '40', 'theme' => 'luc-bao', 'accent' => '#14523D', 'bg' => '#154032', 'desc' => 'Thiệp hoàng gia xanh ngọc lục bảo với khung vòm nhọn viền vàng và chùm lông công hai bên.'],
        ];

        foreach ($vipCardThemeMap as $cardKey => $meta) {
            $cardName = (string) ($cardStyles[$cardKey] ?? $cardKey);
            $showcaseItems[] = [
                'num' => $meta['num'],
                'type' => 'card',
                'key' => $cardKey,
                'name' => $cardName,
                'badge' => 'Bản online',
                'accent' => $meta['accent'],
                'bg' => $meta['bg'],
                'description' => $meta['desc'],
                'demo_slug' => 'thiep-' . $cardKey,
                'preview_url' => '/thiep-cuoi?theme=' . rawurlencode($meta['theme']) . '&mau=' . rawurlencode($cardKey) . '&xem=khach' . $langParam,
                'open_url' => '/thiep-cuoi?theme=' . rawurlencode($meta['theme']) . '&mau=' . rawurlencode($cardKey) . '&xem=khach' . $langParam,
            ];
        }

        $faqs = [
            ['q' => 'Có mất phí không?', 'a' => 'Mã nguồn invitationCard hoàn toàn miễn phí và mở 100% không mã hóa. Bạn có thể tự cài trên máy tính cá nhân, NAS hoặc bất kỳ máy chủ PHP 8 nào mà không bị giới hạn tính năng.'],
            ['q' => 'Ảnh cưới của tôi lưu ở đâu?', 'a' => 'Toàn bộ ảnh cưới, ảnh khách mời gửi lên và cơ sở dữ liệu SQLite được lưu trực tiếp trong thư mục storage/ trên máy chủ của chính bạn — đảm bảo toàn quyền kiểm soát và riêng tư tuyệt đối.'],
            ['q' => 'Máy tắt thì khách có xem được không?', 'a' => 'Nếu chạy cục bộ trên máy cá nhân, khách chỉ xem được khi máy đang bật và có kết nối Internet. Để trang hoạt động 24/24 không cần mở máy tính, bạn có thể triển khai bằng Docker lên VPS, NAS hoặc hosting PHP 8.'],
            ['q' => 'Làm sao có link thiệp riêng gọn đẹp cho từng khách?', 'a' => 'Trong trang Quản trị -> Khách mời, chỉ cần nhập tên khách (hoặc dán danh sách hàng loạt), hệ thống tự động tạo đường dẫn gọn như /co-chu-lan-hung, tự xử lý trùng tên và điền sẵn vai xưng hô.'],
            ['q' => 'Có hỗ trợ gắn tên miền riêng không?', 'a' => 'Hoàn toàn hỗ trợ. Dự án đã kèm sẵn cấu hình Nginx và Dockerfile để bạn trỏ bất kỳ tên miền riêng nào về trang cưới của mình trong vài phút.'],
            ['q' => 'Đăng nhập trang quản trị bằng gì?', 'a' => 'Truy cập /admin để đăng nhập bằng tài khoản quản trị bạn khởi tạo. Trong trang Cài đặt bạn có thể đổi mật khẩu mạnh, bật khóa mật khẩu toàn trang hoặc tải bản sao cơ sở dữ liệu bất cứ lúc nào.'],
            ['q' => 'Khách mời có cần tài khoản hay cài ứng dụng không?', 'a' => 'Không. Khách chỉ cần mở đường dẫn hoặc quét mã QR trên trình duyệt điện thoại (Zalo, Safari, Chrome) để xem thiệp 3D, xác nhận tham dự, gửi lời chúc và tải tối đa 5 ảnh kỷ niệm mỗi lượt.'],
            ['q' => 'Có giới hạn số ảnh trong album không?', 'a' => 'Không giới hạn số lượng album hay ảnh cưới. Hệ thống tự động nén tối ưu nhiều kích thước (thumbnail, medium, gốc) và tự xóa thông tin định vị EXIF đối với ảnh do khách mời tải lên.'],
        ];

        $this->view('public/home', [
            'title' => 'invitationCard — ' . $this->lang->t('home.hero_title'),
            'metaDescription' => $this->lang->t('home.hero_sub'),
            'theme' => 'hoang-kim',
            'showcaseItems' => $showcaseItems,
            'guides' => self::GUIDES,
            'faqs' => $faqs,
        ], 'public');
    }

    public function guideIndex(): void
    {
        $this->view('public/guide', [
            'title' => $this->lang->t('home.guide_kicker') . ' — invitationCard',
            'metaDescription' => $this->lang->t('home.guide_title'),
            'theme' => 'hoang-kim',
            'guides' => self::GUIDES,
            'article' => null,
            'articleSlug' => '',
        ], 'public');
    }

    /** @param array<string, string> $params */
    public function guideDetail(array $params): void
    {
        $slug = (string) ($params['slug'] ?? '');
        if (!isset(self::GUIDES[$slug])) {
            Response::notFound();
        }

        $article = self::GUIDES[$slug];
        $this->view('public/guide', [
            'title' => $article['title'] . ' — Cẩm nang cưới',
            'metaDescription' => $article['excerpt'],
            'theme' => 'hoang-kim',
            'guides' => self::GUIDES,
            'article' => $article,
            'articleSlug' => $slug,
        ], 'public');
    }
}
