<?php

declare(strict_types=1);

use InvitationCard\Core\Database;

/**
 * Khởi tạo dữ liệu mặc định cho lễ cưới Nguyễn Thiện Đoan và Nguyễn Thị Tuyết Anh.
 */
return static function (Database $db): void {
    $now = date('Y-m-d H:i:s');

    $userCount = (int) $db->fetchColumn('SELECT COUNT(*) FROM users');
    if ($userCount === 0) {
        $db->execute(
            'INSERT INTO users (username, password_hash, display_name, session_version, created_at) VALUES (?, ?, ?, 1, ?)',
            [
                'admin',
                password_hash('DoanAnh@2026', PASSWORD_DEFAULT),
                'Nguyễn Thiện Đoan & Nguyễn Thị Tuyết Anh',
                $now,
            ]
        );
    }

    $settingCount = (int) $db->fetchColumn('SELECT COUNT(*) FROM settings');
    if ($settingCount === 0) {
        $events = [
            [
                'id' => 'vu-quy',
                'title' => 'Lễ Vu Quy (Nhà Gái)',
                'date' => '2026-12-20',
                'time' => '09:00',
                'end_time' => '11:30',
                'venue' => 'Tư gia Nhà Gái',
                'address' => 'Quảng Ngãi',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Quang+Ngai',
                'dress_code' => 'Trang phục lịch sự, tông màu sáng hoặc pastel',
            ],
            [
                'id' => 'thanh-hon',
                'title' => 'Lễ Thành Hôn & Tiệc Mừng (Nhà Trai)',
                'date' => '2026-12-20',
                'time' => '11:00',
                'end_time' => '14:30',
                'venue' => 'Tư gia Nhà Trai - Sông Vệ',
                'address' => 'Thị trấn Sông Vệ, Huyện Tư Nghĩa, Tỉnh Quảng Ngãi',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Song+Ve+Tu+Nghia+Quang+Ngai',
                'dress_code' => 'Trang phục dự tiệc trang nhã',
            ],
        ];

        $stories = [
            [
                'year' => '2022',
                'title' => 'Lần đầu gặp gỡ',
                'content' => 'Một cuộc gặp tình cờ nhưng đủ để cả hai nhận ra sự đồng điệu trong từng câu chuyện và cách nhìn cuộc sống.',
            ],
            [
                'year' => '2024',
                'title' => 'Đồng hành qua những cột mốc',
                'content' => 'Cùng nhau sẻ chia những ngày bận rộn, những chuyến đi xa và dần trở thành điểm tựa vững chắc của nhau.',
            ],
            [
                'year' => '2026',
                'title' => 'Chung một mái nhà',
                'content' => 'Chúng mình chính thức bước sang hành trình mới và rất trân trọng sự hiện diện của gia đình cùng những người thương yêu.',
            ],
        ];

        $defaults = [
            'setup_done' => '1',
            'is_published' => '1',
            'groom_name' => 'Nguyễn Thiện Đoan',
            'bride_name' => 'Nguyễn Thị Tuyết Anh',
            'groom_parents' => 'Ông Nguyễn Văn ... & Bà ...',
            'bride_parents' => 'Ông Nguyễn Văn ... & Bà ...',
            'groom_bio' => 'Trưởng thành, điềm đạm và luôn trân trọng từng khoảnh khắc bên gia đình cùng người thương.',
            'bride_bio' => 'Dịu dàng, tinh tế và là nguồn năng lượng ấm áp cho tổ ấm nhỏ của cả hai.',
            'wedding_date' => '2026-12-20',
            'wedding_time' => '11:00',
            'hero_subtitle' => 'Trân trọng kính mời bạn cùng gia đình đến chung vui trong ngày hạnh phúc của chúng mình',
            'opening_quote' => 'Hạnh phúc không phải là điểm đến, mà là hành trình hai người cùng nắm tay nhau đi qua mỗi ngày.',
            'closing_note' => 'Sự hiện diện và lời chúc phúc của Quý vị là món quà trân quý nhất đối với gia đình chúng tôi.',
            'theme' => 'ivory-gold',
            'card_style' => 'wax-seal',
            'effect' => 'petals',
            'story_enabled' => '1',
            'slot_images_json' => '{}',
            'invite_card_enabled' => '1',
            'rsvp_enabled' => '1',
            'wishes_enabled' => '1',
            'wishes_approval' => '0',
            'guest_upload_enabled' => '1',
            'guest_upload_approval' => '0',
            'album_download_enabled' => '1',
            'slideshow_enabled' => '1',
            'gift_enabled' => '1',
            'gift_title' => 'Hộp Mừng Cưới',
            'gift_note' => 'Sự hiện diện của bạn là niềm hạnh phúc lớn nhất của chúng mình. Nếu bạn ở xa không thể trực tiếp tham dự, có thể gửi lời chúc qua thông tin bên dưới.',
            'gift_groom_bank_bin' => '970436',
            'gift_groom_bank_name' => 'Vietcombank',
            'gift_groom_account' => '1027210627',
            'gift_groom_holder' => 'NGUYEN THIEN DOAN',
            'gift_groom_branch' => 'PGD Sông Vệ',
            'gift_groom_qr_image' => '/assets/img/qr-vietcombank.jpg',
            'gift_bride_bank_bin' => '',
            'gift_bride_bank_name' => '',
            'gift_bride_account' => '',
            'gift_bride_holder' => 'NGUYEN THI TUYET ANH',
            'gift_bride_branch' => '',
            'music_file' => '',
            'music_title' => 'Nhạc nền lễ cưới',
            'site_password_hash' => '',
            'default_lang' => 'vi',
            'events_json' => json_encode($events, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'stories_json' => json_encode($stories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ];

        $stmt = $db->pdo()->prepare('INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)');
        foreach ($defaults as $k => $v) {
            $stmt->execute([$k, (string) $v]);
        }
    }

    if ((int) $db->fetchColumn('SELECT COUNT(*) FROM albums') === 0) {
        $db->execute(
            'INSERT INTO albums (title, slug, description, visibility, allow_guest_upload, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
            ['Album Ảnh Cưới', 'anh-cuoi', 'Những khoảnh khắc lưu giữ hành trình tình yêu của Thiện Đoan và Tuyết Anh.', 'public', 0, 1, $now]
        );
        $db->execute(
            'INSERT INTO albums (title, slug, description, visibility, allow_guest_upload, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
            ['Khoảnh Khắc Từ Khách Mời', 'khach-moi', 'Ảnh kỷ niệm do bạn bè và người thân ghi lại trong ngày lễ thành hôn.', 'public', 1, 2, $now]
        );
    }

    if ((int) $db->fetchColumn('SELECT COUNT(*) FROM wedding_tables') === 0) {
        $tables = [
            ['Bàn Gia Đình 01', 'Khu vực sân khấu chính', 10, 'Gia đình hai họ'],
            ['Bàn Gia Đình 02', 'Khu vực sân khấu chính', 10, 'Họ hàng thân thiết'],
            ['Bàn Bạn Bè 01', 'Khu vực trung tâm', 10, 'Nhóm bạn đại học'],
            ['Bàn Đồng Nghiệp 01', 'Khu vực trung tâm', 10, 'Đồng nghiệp công ty'],
        ];
        foreach ($tables as $idx => $t) {
            $db->execute(
                'INSERT INTO wedding_tables (name, area, capacity, note, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?)',
                [$t[0], $t[1], $t[2], $t[3], $idx + 1, $now]
            );
        }
    }

    if ((int) $db->fetchColumn('SELECT COUNT(*) FROM invites') === 0) {
        $sampleInvites = [
            ['inv_sample_01', 'gia-dinh-anh-minh', 'anh_chi', 'Anh chị', 'Minh Khang', 'groom', 'yes', 2, 'both', 'normal', 3],
            ['inv_sample_02', 'ban-thanh-truc', 'ban', 'Bạn', 'Thanh Trúc', 'bride', 'pending', 1, 'both', 'normal', 3],
            ['inv_sample_03', 'co-chu-hai', 'co_chu', 'Cô chú', 'Quang Hải', 'groom', 'yes', 2, 'groom', 'vegetarian', 1],
        ];
        foreach ($sampleInvites as $inv) {
            $db->execute(
                'INSERT INTO invites (code, slug, role_key, salutation, name, side, status, guests, event_choice, dietary, table_id, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$inv[0], $inv[1], $inv[2], $inv[3], $inv[4], $inv[5], $inv[6], $inv[7], $inv[8], $inv[9], $inv[10], $now, $now]
            );
        }
    }

    if ((int) $db->fetchColumn('SELECT COUNT(*) FROM wishes') === 0) {
        $db->execute(
            'INSERT INTO wishes (name, relation, message, status, created_at) VALUES (?, ?, ?, ?, ?)',
            [
                'Gia đình & Bạn bè',
                'Lời chúc khởi đầu',
                'Chúc Nguyễn Thiện Đoan và Nguyễn Thị Tuyết Anh trăm năm hạnh phúc, luôn yêu thương, thấu hiểu và đồng hành cùng nhau trên mọi chặng đường.',
                'approved',
                $now,
            ]
        );
    }

    if ((int) $db->fetchColumn('SELECT COUNT(*) FROM checklist_items') === 0) {
        $items = [
            ['Địa điểm & Tiệc', 'Chốt số lượng bàn tiệc và thực đơn chính thức', 'Chú rể', '2026-12-05', 80000000, 0, 0],
            ['Thiệp mời', 'Hoàn thiện danh sách khách mời và gửi link thiệp cá nhân hóa', 'Cô dâu & Chú rể', '2026-12-01', 3000000, 0, 1],
            ['Chụp ảnh', 'Tải bộ ảnh cưới lên album và chọn ảnh trình chiếu sảnh tiệc', 'Cô dâu', '2026-12-10', 15000000, 0, 0],
            ['Âm thanh & Sảnh tiệc', 'In thẻ QR bàn tiệc đặt tại sảnh đón khách', 'Chú rể', '2026-12-15', 1000000, 0, 0],
        ];
        foreach ($items as $item) {
            $db->execute(
                'INSERT INTO checklist_items (category, title, assignee, due_date, budget_planned, budget_actual, is_done, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$item[0], $item[1], $item[2], $item[3], $item[4], $item[5], $item[6], $now]
            );
        }
    }
};
