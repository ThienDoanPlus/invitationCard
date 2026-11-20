#!/usr/bin/env php
<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$basePath = dirname(__DIR__);
require_once $basePath . '/src/Core/Autoloader.php';
\InvitationCard\Core\Autoloader::register($basePath);

use InvitationCard\Core\App;
use InvitationCard\Models\InviteModel;
use InvitationCard\Models\UserModel;

$app = App::boot($basePath);
$command = (string) ($argv[1] ?? 'help');

switch ($command) {
    case 'status':
        $db = $app->db();
        $invites = (new InviteModel($db))->summary();
        echo "He thong: invitationCard " . (string) $app->config('app.version') . "\n";
        echo "PHP     : " . PHP_VERSION . "\n";
        echo "CSDL    : " . $db->driver() . ($db->driver() === 'sqlite' ? ' (' . $db->sqlitePath() . ')' : '') . "\n";
        echo "Khach   : " . (int) $invites['total_records'] . " ban ghi, du kien tham du " . (int) $invites['expected_guests'] . " nguoi\n";
        exit(0);

    case 'reset-password':
        $userModel = new UserModel($app->db());
        $admin = $userModel->firstAdmin();
        if ($admin === null) {
            fwrite(STDERR, "Khong tim thay tai khoan quan tri.\n");
            exit(1);
        }
        $newPassword = (string) ($argv[2] ?? '');
        if ($newPassword === '') {
            echo "Nhap mat khau moi (toi thieu 8 ky tu): ";
            $newPassword = trim((string) fgets(STDIN));
        }
        if (mb_strlen($newPassword) < 8) {
            fwrite(STDERR, "Mat khau phai co it nhat 8 ky tu.\n");
            exit(1);
        }
        $userModel->updatePassword((int) $admin['id'], $newPassword);
        echo "Da dat lai mat khau cho tai khoan: " . (string) $admin['username'] . "\n";
        exit(0);

    case 'backup':
        $db = $app->db();
        if ($db->driver() !== 'sqlite') {
            fwrite(STDERR, "Lenh sao luu tu dong chi ap dung cho SQLite.\n");
            exit(1);
        }
        $backupDir = $app->basePath('storage/database/backups');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0750, true);
        }
        $dest = $backupDir . '/backup-' . date('Ymd-His') . '.db';
        $db->pdo()->exec("VACUUM INTO '" . str_replace("'", "''", $dest) . "'");
        echo "Da tao ban sao luu tai: " . $dest . "\n";
        exit(0);

    default:
        echo "invitationCard CLI - Cong cu quan tri dong lenh\n\n";
        echo "Cach dung:\n";
        echo "  php bin/cli.php status                  Kiem tra trang thai he thong va CSDL\n";
        echo "  php bin/cli.php reset-password [mk]     Dat lai mat khau tai khoan quan tri\n";
        echo "  php bin/cli.php backup                  Tao ban sao luu co so du lieu SQLite\n";
        exit(0);
}
