<?php

declare(strict_types=1);

use InvitationCard\Core\App;
use InvitationCard\Models\InviteModel;
use InvitationCard\Tests\TestRunner;

return static function (TestRunner $t): void {
    $t->suite('FR-03 & FR-04: Khách mời cá nhân hóa, 18 xưng hô, 20 kiểu thiệp và RSVP', static function (TestRunner $t): void {
        $t->test('FR-02 & FR-03: Cấu hình đủ 23 giao diện, 20 kiểu thiệp mở đầu và 18 nhóm xưng hô Việt Nam', static function (TestRunner $t): void {
            $themes = App::get()->config('themes', []);
            $cards = App::get()->config('card_styles', []);
            $roles = App::get()->config('roles', []);

            $t->assertTrue(count($themes) >= 20, 'Phải có ít nhất 20 giao diện trang cưới.');
            $t->assertSame(20, count($cards), 'Phải có đúng 20 kiểu phong bì thiệp mở đầu.');
            $t->assertSame(18, count($roles), 'Phải có đúng 18 nhóm xưng hô chuẩn Việt Nam.');

            foreach (['sen-hong', 'mai-dao', 'pho-hoi', 'men-lam', 'dong-que', 'hoa-sua', 'bien-xanh', 'tim-hue', 'tinh-khoi', 'dong-ho', 'bac-ha', 'oai-huong', 'hoang-hon', 'hoai-co', 'hoang-kim', 'song-hy', 'tap-chi', 'vuon-hoa', 'dem-sao', 'dat-nung'] as $reqTheme) {
                $t->assertTrue(isset($themes[$reqTheme]), "Thiếu giao diện bắt buộc: {$reqTheme}");
            }
        });

        $t->test('AC-03.1: Tự động sinh slug từ tên khách và xử lý trùng lặp (-2, -3)', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $model = new InviteModel($db);

            $id1 = $model->create(['name' => 'Minh Anh', 'role_key' => 'ban-than']);
            $id2 = $model->create(['name' => 'Minh Anh', 'role_key' => 'ban-than']);
            $id3 = $model->create(['name' => 'Minh Anh', 'role_key' => 'ban-than']);

            $t->assertSame('minh-anh', $model->find($id1)['slug']);
            $t->assertSame('minh-anh-2', $model->find($id2)['slug']);
            $t->assertSame('minh-anh-3', $model->find($id3)['slug']);
        });

        $t->test('QA Stress Test: Tạo hàng loạt 200 khách có ký tự đặc biệt, dấu gạch chéo, trùng tên', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $model = new InviteModel($db);
            $seenSlugs = [];

            for ($i = 1; $i <= 200; $i++) {
                $weirdName = ($i % 5 === 0)
                    ? "Anh/Chị \"Đặc Biệt\" & Gia Đình <test> #$i"
                    : "Nguyễn Văn Trùng Tên " . ($i % 20);
                $id = $model->create(['name' => $weirdName, 'role_key' => 'ban-be', 'side' => $i % 2 === 0 ? 'groom' : 'bride']);
                $row = $model->find($id);
                $slug = (string) $row['slug'];
                $t->assertTrue(preg_match('/^[a-z0-9-]+$/', $slug) === 1, "Slug không an toàn URL: {$slug}");
                $t->assertFalse(isset($seenSlugs[$slug]), "Phát hiện slug bị trùng: {$slug}");
                $seenSlugs[$slug] = true;
            }
            $t->assertSame(200, count($seenSlugs));
        });

        $t->test('FR-03: Thay thế biến động {xung_ho}, {ten}, {cap_doi}, {ngay} trong mẫu tin nhắn mời', static function (TestRunner $t): void {
            $rendered = InviteModel::renderInviteTemplate(
                'Kính mời {xung_ho} {ten} dự lễ cưới của {cap_doi} ngày {ngay}.',
                ['salutation' => 'Anh', 'name' => 'Quốc Bảo'],
                'Nguyễn Tuấn Kiệt & Nguyễn Thị Thanh Thúy',
                '20/12/2026'
            );
            $t->assertSame(
                'Kính mời Anh Quốc Bảo dự lễ cưới của Nguyễn Tuấn Kiệt & Nguyễn Thị Thanh Thúy ngày 20/12/2026.',
                $rendered
            );
        });

        $t->test('AC-04.1, BR-04.1 & BR-04.2: Giới hạn max_guests, từ chối ép guests=0 và ghi đè không tạo trùng bản ghi', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $model = new InviteModel($db);
            $beforeTotal = count($model->listAll());
            $beforeSummary = $model->summary();

            $id = $model->create([
                'name' => 'Hoàng Nam',
                'role_key' => 'anh',
                'side' => 'groom',
                'max_guests' => 2,
            ]);

            // AC-04.1: Gửi 5 người nhưng max_guests = 2 -> bị giới hạn về 2
            $savedId = $model->recordRsvp([
                'invite_id' => $id,
                'name' => 'Hoàng Nam',
                'status' => 'yes',
                'guests' => 5,
                'dietary' => 'vegetarian',
                'message' => 'Chúc mừng hai em',
            ]);
            $t->assertSame($id, $savedId);
            $row = $model->find($id);
            $t->assertSame('yes', $row['status']);
            $t->assertSame(2, (int) $row['guests']);
            $t->assertSame('vegetarian', $row['dietary']);
            $t->assertSame($beforeSummary['expected_guests'] + 2, $model->summary()['expected_guests']);

            // BR-04.2 & BR-04.1: Cập nhật lại thành Từ chối -> ghi đè cùng bản ghi và ép guests = 0
            $model->recordRsvp([
                'invite_id' => $id,
                'name' => 'Hoàng Nam',
                'status' => 'no',
                'guests' => 2,
                'message' => 'Bận công tác đột xuất',
            ]);
            $rowAfter = $model->find($id);
            $t->assertSame('no', $rowAfter['status']);
            $t->assertSame(0, (int) $rowAfter['guests']);
            $t->assertSame($beforeTotal + 1, count($model->listAll()), 'Không được tạo bản ghi trùng lặp khi khách gửi lại RSVP.');

            $summary = $model->summary();
            $t->assertSame($beforeSummary['expected_guests'], $summary['expected_guests']);
            $t->assertSame($beforeSummary['rsvp_no'] + 1, $summary['rsvp_no']);
        });
    });
};
