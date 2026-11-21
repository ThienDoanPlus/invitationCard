<?php

declare(strict_types=1);

namespace InvitationCard\Tests;

use InvitationCard\Core\App;
use InvitationCard\Core\Database;

/**
 * Bộ khung chạy kiểm thử đơn vị gọn nhẹ cho invitationCard, không phụ thuộc thư viện ngoài.
 */
final class TestRunner
{
    private int $passed = 0;
    private int $failed = 0;
    /** @var array<int, string> */
    private array $failures = [];
    private string $currentSuite = '';

    public function suite(string $name, callable $fn): void
    {
        $this->currentSuite = $name;
        echo "\n[SUITE] {$name}\n";
        $fn($this);
    }

    public function test(string $name, callable $fn): void
    {
        try {
            $fn($this);
            $this->passed++;
            echo "  [PASS] {$name}\n";
        } catch (\Throwable $e) {
            $this->failed++;
            $msg = "[{$this->currentSuite}] {$name}: {$e->getMessage()}";
            $this->failures[] = $msg;
            echo "  [FAIL] {$name} -> {$e->getMessage()}\n";
        }
    }

    public function assertTrue(bool $cond, string $msg = 'Kỳ vọng giá trị true.'): void
    {
        if (!$cond) {
            throw new \RuntimeException($msg);
        }
    }

    public function assertFalse(bool $cond, string $msg = 'Kỳ vọng giá trị false.'): void
    {
        if ($cond) {
            throw new \RuntimeException($msg);
        }
    }

    public function assertSame(mixed $expected, mixed $actual, string $msg = ''): void
    {
        if ($expected !== $actual) {
            $detail = sprintf(
                'Kỳ vọng %s, thực tế %s.',
                var_export($expected, true),
                var_export($actual, true)
            );
            throw new \RuntimeException($msg !== '' ? "{$msg} ({$detail})" : $detail);
        }
    }

    public function assertContains(string $needle, string $haystack, string $msg = ''): void
    {
        if (!str_contains($haystack, $needle)) {
            $detail = "Không tìm thấy chuỗi '{$needle}' trong kết quả.";
            throw new \RuntimeException($msg !== '' ? "{$msg} ({$detail})" : $detail);
        }
    }

    public function assertNotContains(string $needle, string $haystack, string $msg = ''): void
    {
        if (str_contains($haystack, $needle)) {
            $detail = "Chuỗi không mong muốn '{$needle}' vẫn xuất hiện trong kết quả.";
            throw new \RuntimeException($msg !== '' ? "{$msg} ({$detail})" : $detail);
        }
    }

    /**
     * Khởi tạo một cơ sở dữ liệu SQLite tạm thời tách biệt hoàn toàn với dữ liệu chạy thật.
     */
    public function freshDb(): Database
    {
        $tmpPath = sys_get_temp_dir() . '/ic_test_' . bin2hex(random_bytes(8)) . '.db';
        $db = new Database(App::get()->basePath(), [
            'driver' => 'sqlite',
            'sqlite_path' => $tmpPath,
        ]);
        $db->migrateAndSeed();
        register_shutdown_function(static function () use ($tmpPath): void {
            @unlink($tmpPath);
            @unlink($tmpPath . '-wal');
            @unlink($tmpPath . '-shm');
        });

        return $db;
    }

    public function summary(): int
    {
        $total = $this->passed + $this->failed;
        echo "\n========================================\n";
        echo "KET QUA KIEM THU: {$this->passed}/{$total} PASS, {$this->failed} FAIL\n";
        if ($this->failures !== []) {
            echo "CHI TIET LOI:\n";
            foreach ($this->failures as $f) {
                echo " - {$f}\n";
            }
        }
        echo "========================================\n";

        return $this->failed === 0 ? 0 : 1;
    }
}
