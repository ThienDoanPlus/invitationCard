<?php

declare(strict_types=1);

use InvitationCard\Core\App;
use InvitationCard\Models\ChecklistModel;
use InvitationCard\Models\GuestPhotoModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Models\TableModel;
use InvitationCard\Models\WishModel;
use InvitationCard\Services\ImageService;
use InvitationCard\Tests\TestRunner;

return static function (TestRunner $t): void {
    $t->suite('FR-05 & Quản trị: Tải ảnh GuestPhoto tách biệt, Kiểm duyệt, Bàn tiệc và Kế hoạch', static function (TestRunner $t): void {
        $t->test('AC-05.1 & AC-05.2: Xử lý ảnh hợp lệ vào kho guest_photos riêng, xóa EXIF và dọn tệp sạch sẽ', static function (TestRunner $t): void {
            $tmpImg = sys_get_temp_dir() . '/ic_valid_' . bin2hex(random_bytes(4)) . '.png';
            $im = imagecreatetruecolor(320, 240);
            $bg = imagecolorallocate($im, 194, 152, 91);
            imagefill($im, 0, 0, $bg);
            imagepng($im, $tmpImg);
            imagedestroy($im);

            $res = ImageService::processUpload($tmpImg, 10, 'guest_photos', true);
            @unlink($tmpImg);

            $t->assertTrue($res['ok'], 'Ảnh PNG hợp lệ phải được xử lý thành công.');
            $t->assertSame('jpg', $res['ext'], 'Khi stripExifOriginal=true ảnh phải được mã hóa lại sang JPG sạch EXIF.');
            $t->assertSame(320, $res['width']);
            $t->assertSame(240, $res['height']);

            $sub = substr($res['file_key'], 0, 2);
            $base = App::get()->basePath('storage/uploads/guest_photos/' . $sub . '/' . $res['file_key']);
            $t->assertTrue(is_file($base . '_o.jpg'), 'Thiếu bản ảnh gốc đã xóa EXIF.');
            $t->assertTrue(is_file($base . '_m.jpg'), 'Thiếu bản ảnh medium.');
            $t->assertTrue(is_file($base . '_t.jpg'), 'Thiếu bản ảnh thumbnail.');

            $url = ImageService::url($res['file_key'], 'm', $res['ext'], 'guest_photos');
            $t->assertContains('/media/guest_photos/', $url);

            ImageService::removePhoto($res['file_key'], $res['ext'], 'guest_photos');
            $t->assertFalse(is_file($base . '_o.jpg'), 'Ảnh phải được xóa sạch sau removePhoto().');
        });

        $t->test('FR-05: Bảng guest_photos tách biệt hoàn toàn với bảng photos của quản trị và hỗ trợ duyệt/ẩn/xóa', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $gpModel = new GuestPhotoModel($db);
            $photoModel = new PhotoModel($db);

            $gid = $gpModel->create([
                'file_key' => str_repeat('d', 32),
                'ext' => 'jpg',
                'orig_name' => 'tiec-cuoi.jpg',
                'width' => 1200,
                'height' => 800,
                'size_bytes' => 250000,
                'guest_name' => 'Chị Lan',
                'caption' => 'Khoảnh khắc đẹp',
                'status' => 'pending',
                'uploader_ip' => '198.51.100.1',
            ]);

            $t->assertSame(1, $gpModel->countPending());
            $t->assertSame(0, count($gpModel->approved()));
            $t->assertSame(0, $photoModel->countPending(), 'Ảnh khách mời không được trộn vào bảng photos chính.');

            $gpModel->setStatus($gid, 'approved');
            $t->assertSame(0, $gpModel->countPending());
            $t->assertSame(1, count($gpModel->approved()));

            $gpModel->delete($gid);
            $t->assertSame(null, $gpModel->find($gid));
        });

        $t->test('Kiểm duyệt sổ lời chúc (WishModel) hoạt động đúng trạng thái pending/approved/hidden/delete', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $wishModel = new WishModel($db);
            $beforeApproved = count($wishModel->approved());
            $beforePending = $wishModel->countPending();

            $id = $wishModel->create('Anh Tuấn', 'Bạn đại học', 'Chúc trăm năm hạnh phúc', 'pending', '127.0.0.1');
            $t->assertSame($beforePending + 1, $wishModel->countPending());
            $wishModel->setStatus($id, 'approved');
            $t->assertSame($beforePending, $wishModel->countPending());
            $t->assertSame($beforeApproved + 1, count($wishModel->approved()));
            $wishModel->delete($id);
            $t->assertSame($beforeApproved, count($wishModel->approved()));
        });

        $t->test('Sơ đồ bàn tiệc (TableModel) và kế hoạch ngân sách (ChecklistModel) tính toán chính xác', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $tableModel = new TableModel($db);
            $tid = $tableModel->create('Bàn VIP 01', 'Khu trung tâm', 10, 'Gia đình hai họ');
            $t->assertTrue($tid > 0);
            $tables = $tableModel->listWithStats();
            $t->assertTrue(count($tables) >= 1);

            $checkModel = new ChecklistModel($db);
            $before = $checkModel->summary();
            $cid = $checkModel->create('Trang trí', 'Đặt hoa tươi sảnh tiệc', 'Cô dâu', '2026-12-15', 15000000, 12000000);
            $checkModel->toggle($cid);
            $after = $checkModel->summary();
            $t->assertSame($before['total'] + 1, $after['total']);
            $t->assertSame($before['done'] + 1, $after['done']);
            $t->assertSame($before['planned'] + 15000000, $after['planned']);
            $t->assertSame($before['actual'] + 12000000, $after['actual']);
        });
    });
};
