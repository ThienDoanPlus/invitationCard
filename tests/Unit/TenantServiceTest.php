<?php

declare(strict_types=1);

use InvitationCard\Core\App;
use InvitationCard\Models\SettingModel;
use InvitationCard\Models\UserModel;
use InvitationCard\Services\TenantService;
use InvitationCard\Tests\TestRunner;

return static function (TestRunner $t): void {
    $t->suite('Nền tảng Multi-Tenant (Tách biệt CSDL từng cặp đôi & Đường dẫn riêng)', static function (TestRunner $t): void {
        $t->test('TenantService chuẩn hóa slug tiếng Việt và chặn đường dẫn hệ thống', static function (TestRunner $t): void {
            $t->assertSame('minh-hoang-thu-ha', TenantService::slugify('Minh Hoàng & Thu Hà'));
            $t->assertSame(null, TenantService::validateSlug('minh-hoang-thu-ha'));
            $t->assertTrue(TenantService::validateSlug('admin') !== null, 'Phải chặn slug hệ thống admin.');
            $t->assertTrue(TenantService::validateSlug('w') !== null, 'Phải chặn slug hệ thống w.');
            $t->assertTrue(TenantService::validateSlug('ab') !== null, 'Slug quá ngắn dưới 3 ký tự phải bị từ chối.');
            $t->assertTrue(TenantService::validateSlug('-abc-') !== null, 'Slug có gạch ngang đầu/cuối phải bị từ chối.');
        });

        $t->test('TenantService tách đúng tên chú rể và cô dâu từ chuỗi hiển thị', static function (TestRunner $t): void {
            [$g1, $b1] = TenantService::splitCoupleNames('Lê Minh Hoàng & Trần Thu Hà');
            $t->assertSame('Lê Minh Hoàng', $g1);
            $t->assertSame('Trần Thu Hà', $b1);

            [$g2, $b2] = TenantService::splitCoupleNames('Đức Anh và Bảo Ngọc');
            $t->assertSame('Đức Anh', $g2);
            $t->assertSame('Bảo Ngọc', $b2);
        });

        $t->test('TenantService nhận diện đúng wildcard subdomain và bỏ qua localhost/IP/www', static function (TestRunner $t): void {
            $t->assertSame('', TenantService::resolveSubdomainSlug('localhost:8686'));
            $t->assertSame('', TenantService::resolveSubdomainSlug('127.0.0.1:8686'));
            $t->assertSame('', TenantService::resolveSubdomainSlug('www.thiepcuoi.vn', 'thiepcuoi.vn'));
            $t->assertSame('', TenantService::resolveSubdomainSlug('thiepcuoi.vn', 'thiepcuoi.vn'));
            $t->assertSame('minh-hoang', TenantService::resolveSubdomainSlug('minh-hoang.thiepcuoi.vn', 'thiepcuoi.vn'));
            $t->assertSame('cap-doi-vip', TenantService::resolveSubdomainSlug('cap-doi-vip.example.com'));
        });

        $t->test('Tạo và kích hoạt 2 không gian cặp đôi độc lập có CSDL SQLite tách biệt hoàn toàn', static function (TestRunner $t): void {
            $app = App::get();
            $masterDb = $app->masterDb();
            $userModel = new UserModel($masterDb);
            $suffix = bin2hex(random_bytes(3));
            $u1Name = 'mt_test_a_' . $suffix;
            $u2Name = 'mt_test_b_' . $suffix;
            $slugA = 'mt-couple-a-' . $suffix;
            $slugB = 'mt-couple-b-' . $suffix;

            try {
                $userA = $userModel->create($u1Name, 'StrongPass@123', 'Hoàng Nam & Phương Linh');
                $userB = $userModel->create($u2Name, 'StrongPass@123', 'Gia Bảo & Minh Châu');

                $weddingA = TenantService::createForUser($app, (int) $userA['id'], $slugA, 'Hoàng Nam & Phương Linh');
                $weddingB = TenantService::createForUser($app, (int) $userB['id'], $slugB, 'Gia Bảo & Minh Châu');

                $t->assertSame($slugA, (string) $weddingA['slug']);
                $t->assertSame($slugB, (string) $weddingB['slug']);

                $app->activateTenant($weddingA);
                $t->assertSame('/w/' . $slugA, $app->publicPrefix());
                $settingsA = new SettingModel($app->db());
                $t->assertSame('Hoàng Nam', $settingsA->get('groom_name'));
                $t->assertSame('Phương Linh', $settingsA->get('bride_name'));
                $t->assertSame('', $settingsA->get('gift_groom_account'), 'Cặp đôi mới không được thừa hưởng STK demo gốc.');

                $app->activateTenant($weddingB);
                $t->assertSame('/w/' . $slugB, $app->publicPrefix());
                $settingsB = new SettingModel($app->db());
                $t->assertSame('Gia Bảo', $settingsB->get('groom_name'));
                $t->assertSame('Minh Châu', $settingsB->get('bride_name'));

                // Sửa dữ liệu cặp đôi B không ảnh hưởng cặp đôi A hay master DB
                $settingsB->set('groom_name', 'Gia Bảo Updated');
                $app->activateTenant($weddingA);
                $t->assertSame('Hoàng Nam', (new SettingModel($app->db()))->get('groom_name'));

                $app->resetToMaster();
                $t->assertSame('', $app->publicPrefix());
                $t->assertSame('Nguyễn Tuấn Kiệt', (new SettingModel($app->db()))->get('groom_name'));
            } finally {
                $app->releaseTenantDb($slugA);
                $app->releaseTenantDb($slugB);
                $app->resetToMaster();
                $masterDb->execute('DELETE FROM weddings WHERE slug IN (?, ?)', [$slugA, $slugB]);
                $masterDb->execute('DELETE FROM users WHERE username IN (?, ?)', [$u1Name, $u2Name]);
                foreach ([$slugA, $slugB] as $s) {
                    $p = TenantService::tenantDbPath($app->basePath(), $s);
                    foreach (['', '-wal', '-shm'] as $ext) {
                        if (is_file($p . $ext)) {
                            @unlink($p . $ext);
                        }
                    }
                }
            }
        });
    });
};
