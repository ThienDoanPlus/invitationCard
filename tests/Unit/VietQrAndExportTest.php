<?php

declare(strict_types=1);

use InvitationCard\Services\IcsGenerator;
use InvitationCard\Services\VietQrService;
use InvitationCard\Services\XlsxExporter;
use InvitationCard\Tests\TestRunner;

return static function (TestRunner $t): void {
    $t->suite('VietQR EMVCo, Xuất Excel .xlsx (AC-04.2) và Lịch ICS', static function (TestRunner $t): void {
        $t->test('VietQR tĩnh khớp chính xác 100% mã QR Vietcombank 1027210627 của NGUYEN TUAN KIET', static function (TestRunner $t): void {
            $expected = '00020101021138540010A00000072701240006970436011010272106270208QRIBFTTA53037045802VN63041981';
            $actual = VietQrService::buildPayload('970436', '1027210627');
            $t->assertSame($expected, $actual);
        });

        $t->test('VietQR động sinh đúng số tiền, nội dung không dấu và mã kiểm tra CRC16-CCITT', static function (TestRunner $t): void {
            $payload = VietQrService::buildPayload('970436', '1027210627', 1000000, 'Chúc mừng hạnh phúc Kiệt & Thúy!');
            $t->assertContains('010212', $payload, 'QR động phải có Point of Initiation Method 12.');
            $t->assertContains('54071000000', $payload, 'Thiếu thẻ số tiền 1000000.');
            $t->assertContains('chuc mung hanh phuc kiet thuy', $payload, 'Nội dung phải được bỏ dấu tiếng Việt.');

            $body = substr($payload, 0, -4);
            $crc = substr($payload, -4);
            $t->assertSame(VietQrService::crc16Ccitt($body), $crc, 'Mã kiểm tra CRC16 cuối chuỗi không hợp lệ.');
        });

        $t->test('AC-04.2: XlsxExporter tạo tệp .xlsx OpenXML hợp lệ và bảo toàn tiếng Việt UTF-8', static function (TestRunner $t): void {
            $binary = XlsxExporter::build(
                ['Khách mời', 'Trạng thái', 'Thực đơn', 'Ghi chú'],
                [
                    ['Nguyễn Tuấn Kiệt & Nguyễn Thị Thanh Thúy', 'Tham dự', 'Ăn chay', 'Bàn VIP <1>'],
                    ['Trần Minh Quân', 'Từ chối', 'Tiêu chuẩn', 'Gửi lời chúc mừng hạnh phúc'],
                ]
            );
            $t->assertTrue(str_starts_with($binary, "PK\x03\x04"), 'Tệp .xlsx phải bắt đầu bằng chữ ký ZIP PK.');

            $tmp = tempnam(sys_get_temp_dir(), 'ic_xlsx_');
            file_put_contents($tmp, $binary);
            $zip = new \ZipArchive();
            $opened = $zip->open($tmp);
            $t->assertTrue($opened === true, 'Không thể mở tệp .xlsx như một gói ZIP hợp lệ.');
            $sheetXml = (string) $zip->getFromName('xl/worksheets/sheet1.xml');
            $typesXml = (string) $zip->getFromName('[Content_Types].xml');
            $zip->close();
            @unlink($tmp);

            $t->assertContains('spreadsheetml', $typesXml);
            $t->assertContains('Nguyễn Tuấn Kiệt &amp; Nguyễn Thị Thanh Thúy', $sheetXml);
            $t->assertContains('Ăn chay', $sheetXml);
            $t->assertContains('Bàn VIP &lt;1&gt;', $sheetXml);
        });

        $t->test('IcsGenerator tạo tệp lịch VCALENDAR chuẩn RFC 5545 và URL Google Calendar', static function (TestRunner $t): void {
            $ics = IcsGenerator::buildEvent(
                'le-thanh-hon',
                'Lễ Thành Hôn - Tuấn Kiệt & Thanh Thúy',
                '2026-12-20',
                '11:00',
                '14:00',
                'Tư Gia Nhà Trai, Quảng Ngãi',
                'Trân trọng kính mời'
            );
            $t->assertContains('BEGIN:VCALENDAR', $ics);
            $t->assertContains('BEGIN:VEVENT', $ics);
            $t->assertContains('DTSTART;TZID=Asia/Ho_Chi_Minh:20261220T110000', $ics);
            $t->assertContains('END:VCALENDAR', $ics);

            $gcal = IcsGenerator::googleCalendarUrl('Lễ cưới', '2026-12-20', '11:00', '14:00', 'Quảng Ngãi', 'Mô tả');
            $t->assertContains('calendar.google.com/calendar/render', $gcal);
            $t->assertContains('20261220T110000', $gcal);
        });
    });
};
