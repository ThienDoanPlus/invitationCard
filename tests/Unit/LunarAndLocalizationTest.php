<?php

declare(strict_types=1);

use InvitationCard\Services\Localization;
use InvitationCard\Services\LunarCalendar;
use InvitationCard\Tests\TestRunner;

return static function (TestRunner $t): void {
    $t->suite('FR-01 & FR-06: Lịch Âm dương và Đa ngôn ngữ 6 thứ tiếng', static function (TestRunner $t): void {
        $t->test('BR-01.1: Quy đổi ngày cưới 2026-12-20 sang Âm lịch chính xác (12/11 Bính Ngọ)', static function (TestRunner $t): void {
            $lunar = LunarCalendar::fromSolarString('2026-12-20');
            $t->assertTrue($lunar !== null, 'Kết quả quy đổi Âm lịch không được rỗng.');
            $t->assertSame(12, $lunar['day']);
            $t->assertSame(11, $lunar['month']);
            $t->assertSame(2026, $lunar['year']);
            $t->assertSame('Bính Ngọ', $lunar['can_chi']);
            $t->assertContains('12 tháng 11 năm Bính Ngọ', $lunar['formatted']);
        });

        $t->test('Quy đổi ngày Tết Nguyên Đán 2026-02-17 sang mùng 1 tháng 1 năm Bính Ngọ', static function (TestRunner $t): void {
            $lunar = LunarCalendar::fromSolarString('2026-02-17');
            $t->assertTrue($lunar !== null);
            $t->assertSame(1, $lunar['day']);
            $t->assertSame(1, $lunar['month']);
            $t->assertSame('Bính Ngọ', $lunar['can_chi']);
        });

        $t->test('Xử lý chuỗi ngày không hợp lệ trả về null an toàn', static function (TestRunner $t): void {
            $t->assertSame(null, LunarCalendar::fromSolarString('not-a-date'));
            $t->assertSame(null, LunarCalendar::fromSolarString(''));
        });

        $t->test('FR-06: Hỗ trợ đầy đủ 6 ngôn ngữ i18n (vi, en, zh, th, lo, fr) qua tệp lang/*.php', static function (TestRunner $t): void {
            $t->assertSame(['vi', 'en', 'zh', 'th', 'lo', 'fr'], array_keys(Localization::SUPPORTED));
            foreach (array_keys(Localization::SUPPORTED) as $code) {
                $loc = new Localization($code);
                $t->assertSame($code, $loc->code());
                $t->assertTrue($loc->t('hero.ceremony') !== 'hero.ceremony');
                $t->assertTrue($loc->t('nav.couple') !== 'nav.couple');
                $t->assertTrue($loc->t('music.section_title') !== 'music.section_title');
                $t->assertTrue(count($loc->clientMessages()) >= 80);
            }
            $en = new Localization('en');
            $t->assertSame('RSVP', $en->t('Xác Nhận Tham Dự'));
            $t->assertSame('Wedding Music', $en->t('music.section_title'));
            $fr = new Localization('fr');
            $t->assertSame('Livre d’Or', $fr->t('Sổ Lời Chúc'));
            $zh = new Localization('zh');
            $t->assertSame('结婚典礼', $zh->t('Lễ Thành Hôn'));
        });

        $t->test('BR-06.1: Tự động nhận diện ngôn ngữ từ Accept-Language header', static function (TestRunner $t): void {
            $t->assertSame('fr', Localization::detectFromHeader('fr-FR,fr;q=0.9,en-US;q=0.8'));
            $t->assertSame('th', Localization::detectFromHeader('th-TH,th;q=0.9'));
            $t->assertSame('zh', Localization::detectFromHeader('zh-CN,zh;q=0.9'));
            $t->assertSame('lo', Localization::detectFromHeader('lo-LA,lo;q=0.9'));
            $t->assertSame('en', Localization::detectFromHeader('en-GB,en;q=0.8'));
            $t->assertSame('vi', Localization::detectFromHeader('de-DE,ja-JP;q=0.8', 'vi'));
        });

        $t->test('BR-06.2: Bản địa hóa ngày cưới (Phật lịch Thái +543, Âm lịch Trung/Việt) và câu chào quốc tế', static function (TestRunner $t): void {
            $thDate = (new Localization('th'))->formatCulturalDate('2026-12-20');
            $t->assertContains('2569', $thDate['primary'], 'Năm Phật lịch Thái phải là 2026 + 543 = 2569.');

            $zhDate = (new Localization('zh'))->formatCulturalDate('2026-12-20');
            $t->assertContains('2026年12月20日', $zhDate['primary']);
            $t->assertContains('农历', $zhDate['secondary']);

            $viDate = (new Localization('vi'))->formatCulturalDate('2026-12-20');
            $t->assertContains('20 . 12 . 2026', $viDate['primary']);
            $t->assertContains('Âm lịch', $viDate['secondary']);

            $enGreeting = (new Localization('en'))->formatInternationalGreeting('John Smith', 'Kính mời Anh John');
            $t->assertContains('Mr. & Mrs.', $enGreeting);

            $frGreeting = (new Localization('fr'))->formatInternationalGreeting('Dupont', 'Kính mời Ông Dupont');
            $t->assertContains('M. & Mme', $frGreeting);
        });
    });
};
