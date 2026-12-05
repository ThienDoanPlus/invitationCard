<?php

declare(strict_types=1);

use InvitationCard\Services\ImageService;
use InvitationCard\Services\RateLimiter;
use InvitationCard\Services\SanitizerService;
use InvitationCard\Tests\TestRunner;

return static function (TestRunner $t): void {
    $t->suite('NFR-04 & FR-05: Bảo mật XSS, Magic Bytes Upload và Rate Limiter', static function (TestRunner $t): void {
        $t->test('NFR-04: SanitizerService loại bỏ hoàn toàn payload XSS <script>, <iframe> và HTML nguy hiểm', static function (TestRunner $t): void {
            $dirty = 'Chúc mừng <script>alert("xss")</script> <b>Kiệt & Thúy</b> <iframe src="http://evil.test"></iframe>';
            $clean = SanitizerService::cleanText($dirty, 200);
            $t->assertNotContains('<script>', $clean);
            $t->assertNotContains('alert(', $clean);
            $t->assertNotContains('<iframe', $clean);
            $t->assertNotContains('<b>', $clean);
            $t->assertContains('Chúc mừng', $clean);
            $t->assertContains('Kiệt & Thúy', $clean);
        });

        $t->test('NFR-04: Chặn URL javascript:, giữ URL hợp lệ và tách tọa độ Google Maps', static function (TestRunner $t): void {
            $t->assertSame('', SanitizerService::cleanUrl('javascript:alert(1)'));
            $t->assertSame('', SanitizerService::cleanUrl('data:text/html,<script>alert(1)</script>'));
            $map = 'https://www.google.com/maps/@15.120512,108.804731,17z';
            $t->assertSame($map, SanitizerService::cleanUrl($map));
            $coords = SanitizerService::extractMapCoords($map);
            $t->assertSame('15.120512,108.804731', $coords);
        });

        $t->test('NFR-04: Chuẩn hóa mã màu Hex chống chèn CSS Injection', static function (TestRunner $t): void {
            $t->assertSame('#A1B2C3', SanitizerService::cleanColor('#A1B2C3'));
            $t->assertSame('#2A241B', SanitizerService::cleanColor('red; background:url(javascript:alert(1))', '#2A241B'));
        });

        $t->test('BR-05.1 & AC-05.1: Từ chối tệp .php/.exe giả mạo đuôi .jpg bằng kiểm tra Magic Bytes (HTTP 400)', static function (TestRunner $t): void {
            $fakePhp = sys_get_temp_dir() . '/ic_fake_' . bin2hex(random_bytes(4)) . '.jpg';
            file_put_contents($fakePhp, "<?php system(\$_GET['cmd']); ?>");
            $resPhp = ImageService::processUpload($fakePhp, 10, 'guest_photos', true);
            @unlink($fakePhp);
            $t->assertFalse($resPhp['ok']);
            $t->assertSame(400, $resPhp['code']);

            $fakeExe = sys_get_temp_dir() . '/ic_exe_' . bin2hex(random_bytes(4)) . '.jpg';
            file_put_contents($fakeExe, "MZ\x90\x00\x03\x00\x00\x00fake-pe-binary-header");
            $resExe = ImageService::processUpload($fakeExe, 10, 'guest_photos', true);
            @unlink($fakeExe);
            $t->assertFalse($resExe['ok']);
            $t->assertSame(400, $resExe['code']);

            $fakeHeic = sys_get_temp_dir() . '/ic_heic_' . bin2hex(random_bytes(4)) . '.heic';
            file_put_contents($fakeHeic, "\x00\x00\x00\x18ftypheic\x00\x00\x00\x00");
            $t->assertSame('image/heic', ImageService::detectMagicMime($fakeHeic));
            $resHeic = ImageService::processUpload($fakeHeic, 10, 'guest_photos', true);
            @unlink($fakeHeic);
            $t->assertFalse($resHeic['ok']);
            $t->assertSame(400, $resHeic['code']);
        });

        $t->test('BR-05.1: Từ chối ảnh vượt quá giới hạn dung lượng 10MB (HTTP 413)', static function (TestRunner $t): void {
            $bigFile = sys_get_temp_dir() . '/ic_big_' . bin2hex(random_bytes(4)) . '.jpg';
            $fp = fopen($bigFile, 'wb');
            fwrite($fp, "\xFF\xD8\xFF\xE0");
            fseek($fp, 11 * 1024 * 1024);
            fwrite($fp, "\x00");
            fclose($fp);

            $res = ImageService::processUpload($bigFile, 10, 'guest_photos', true);
            @unlink($bigFile);
            $t->assertFalse($res['ok']);
            $t->assertSame(413, $res['code']);
        });

        $t->test('BR-05.1: RateLimiter chặn sau 20 ảnh tải lên từ cùng 1 IP trong 10 phút', static function (TestRunner $t): void {
            $db = $t->freshDb();
            $limiter = new RateLimiter($db);
            $ip = '203.0.113.45';
            for ($i = 0; $i < 20; $i++) {
                $t->assertTrue($limiter->allowed('guest_upload', $ip), "Lượt tải thứ " . ($i + 1) . " phải được phép.");
                $limiter->hit('guest_upload', $ip);
            }
            $t->assertFalse($limiter->allowed('guest_upload', $ip), 'Lượt tải thứ 21 trong 10 phút phải bị chặn.');
        });
    });
};
