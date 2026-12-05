<?php

declare(strict_types=1);

use InvitationCard\Models\InviteModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Models\SettingModel;
use InvitationCard\Services\SiteConfigService;
use InvitationCard\Tests\TestRunner;

return static function (TestRunner $t): void {
    $t->suite('FR-01 & FR-02: Khởi tạo 3 bước, Tách biệt Dữ liệu-Giao diện và Nháp-Xuất bản', static function (TestRunner $t): void {
        $t->test('AC-01.1 & BR-02.1: Onboarding Wizard 3 trường bắt buộc, tính âm lịch và mặc định ẩn khối Mừng cưới', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $settings = new SettingModel($db);
            $svc = new SiteConfigService($db, $settings);

            $badEmpty = $svc->runOnboardingWizard('', 'Nguyễn Thị Thanh Thúy', '2026-12-20');
            $t->assertFalse($badEmpty['ok'], 'Phải từ chối khi thiếu tên Chú rể.');

            $badDate = $svc->runOnboardingWizard('Nguyễn Tuấn Kiệt', 'Nguyễn Thị Thanh Thúy', '2026-02-30');
            $t->assertFalse($badDate['ok'], 'Phải từ chối ngày dương lịch không tồn tại.');

            $ok = $svc->runOnboardingWizard('Nguyễn Tuấn Kiệt', 'Nguyễn Thị Thanh Thúy', '2026-12-20');
            $t->assertTrue($ok['ok']);
            $draft = $svc->draft();
            $t->assertSame('Nguyễn Tuấn Kiệt', $draft['groom_name']);
            $t->assertSame('Nguyễn Thị Thanh Thúy', $draft['bride_name']);
            $t->assertSame('2026-12-20', $draft['wedding_date']);
            $t->assertContains('Bính Ngọ', (string) $draft['wedding_lunar']);
            $t->assertFalse((bool) $draft['blocks']['gift'], 'BR-02.1: Khối mừng cưới phải tắt mặc định sau khởi tạo.');
        });

        $t->test('AC-02.1 & AC-02.2 & NFR-03: Sửa bản nháp không ảnh hưởng bản khách đang xem tới khi Xuất bản', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $settings = new SettingModel($db);
            $svc = new SiteConfigService($db, $settings);

            // Xuất bản trạng thái ban đầu
            $svc->publish();
            $t->assertFalse($svc->hasUnpublishedChanges());

            // Sửa bản nháp (tên cô dâu, đổi giao diện, tắt khối story)
            $svc->patchDraft([
                'hero_subtitle' => 'Bản nháp đang chỉnh sửa thử nghiệm',
                'theme' => 'tim-hue',
                'effect' => 'stars',
            ]);
            $draft = $svc->draft();
            $draft['blocks']['story'] = false;
            $svc->saveDraft($draft);

            $t->assertTrue($svc->hasUnpublishedChanges(), 'Phải phát hiện có thay đổi chưa xuất bản.');
            $t->assertSame('Bản nháp đang chỉnh sửa thử nghiệm', $svc->draft()['hero_subtitle']);
            $t->assertSame('tim-hue', $svc->draft()['theme']);
            $t->assertFalse($svc->draft()['blocks']['story']);

            // Khách mời vẫn đọc bản published cũ (AC-02.2)
            $pubBefore = $svc->published();
            $t->assertTrue($pubBefore['hero_subtitle'] !== 'Bản nháp đang chỉnh sửa thử nghiệm');
            $t->assertTrue($pubBefore['theme'] !== 'tim-hue');
            $t->assertTrue((bool) $pubBefore['blocks']['story']);

            // Chuyển giao diện không làm mất dữ liệu văn bản (Data-Theme Separation)
            $svc->patchDraft(['theme' => 'pho-hoi']);
            $t->assertSame('Bản nháp đang chỉnh sửa thử nghiệm', $svc->draft()['hero_subtitle']);
            $t->assertSame('Nguyễn Tuấn Kiệt', $svc->draft()['groom_name']);

            // Xuất bản -> Khách thấy ngay dữ liệu mới
            $svc->publish();
            $t->assertFalse($svc->hasUnpublishedChanges());
            $pubAfter = $svc->published();
            $t->assertSame('Bản nháp đang chỉnh sửa thử nghiệm', $pubAfter['hero_subtitle']);
            $t->assertSame('pho-hoi', $pubAfter['theme']);
            $t->assertFalse((bool) $pubAfter['blocks']['story']);
        });

        $t->test('AC-02.3: Chuẩn hóa tọa độ crop_data {x, y, zoom} trong giới hạn an toàn và giới hạn 6 cột mốc', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $settings = new SettingModel($db);
            $svc = new SiteConfigService($db, $settings);

            $draft = $svc->draft();
            $draft['slot_images']['hero'] = [
                'file_key' => str_repeat('a', 32),
                'ext' => 'jpg',
                'x' => 180,
                'y' => -20,
                'zoom' => 5.5,
            ];
            $draft['stories'] = array_fill(0, 10, ['year' => '2026', 'title' => 'Mốc', 'content' => 'Nội dung']);
            $svc->saveDraft($draft);

            $saved = $svc->draft();
            $t->assertSame(100, $saved['slot_images']['hero']['x']);
            $t->assertSame(0, $saved['slot_images']['hero']['y']);
            $t->assertSame(3.0, $saved['slot_images']['hero']['zoom']);
            $t->assertSame(6, count($saved['stories']), 'Chuyện tình yêu phải giới hạn tối đa 6 cột mốc.');
            $t->assertSame(8, count($saved['blocks']), 'Phải luôn có đủ 8 khối nội dung chuẩn.');
        });

        $t->test('AC-01.2 & BR-01.2: Checklist 7 bước tự động đánh dấu hoàn thành theo dữ liệu thực tế', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $settings = new SettingModel($db);
            $svc = new SiteConfigService($db, $settings);

            $initial = $svc->onboardingChecklist();
            $t->assertSame(7, $initial['total']);

            // Thêm ảnh bìa, ảnh album, khách mời và xuất bản -> hoàn thành đủ 7/7 bước
            $draft = $svc->draft();
            $draft['slot_images']['hero'] = ['file_key' => str_repeat('b', 32), 'ext' => 'jpg', 'x' => 50, 'y' => 50, 'zoom' => 1.0];
            $svc->saveDraft($draft);

            $photoModel = new PhotoModel($db);
            $photoModel->create([
                'album_id' => 1,
                'file_key' => str_repeat('c', 32),
                'ext' => 'jpg',
                'orig_name' => 'demo.jpg',
                'status' => 'approved',
                'source' => 'owner',
            ]);

            $inviteModel = new InviteModel($db);
            $inviteModel->create(['name' => 'Minh Khang', 'role_key' => 'ban-than', 'side' => 'groom']);
            $svc->publish();

            $final = $svc->onboardingChecklist();
            $t->assertSame(7, $final['completed'], 'Sau khi đủ 7 điều kiện, checklist phải đạt 7/7.');
        });
    });
};
