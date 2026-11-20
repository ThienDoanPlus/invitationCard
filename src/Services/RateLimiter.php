<?php

declare(strict_types=1);

namespace InvitationCard\Services;

use InvitationCard\Core\App;
use InvitationCard\Core\Database;

/**
 * Kiểm soát tần suất truy cập theo hành động và địa chỉ IP nhằm phòng chống brute-force và spam.
 */
final class RateLimiter
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allowed(string $scope, string $identity): bool
    {
        [$limit, $window] = $this->policy($scope);
        $since = time() - $window;
        $count = (int) $this->db->fetchColumn(
            'SELECT COUNT(*) FROM rate_events WHERE scope = ? AND identity = ? AND created_at >= ?',
            [$scope, $identity, $since]
        );

        return $count < $limit;
    }

    public function hit(string $scope, string $identity): void
    {
        $now = time();
        $this->db->execute(
            'INSERT INTO rate_events (scope, identity, created_at) VALUES (?, ?, ?)',
            [$scope, $identity, $now]
        );

        if (random_int(1, 25) === 1) {
            $this->db->execute('DELETE FROM rate_events WHERE created_at < ?', [$now - 86400]);
        }
    }

    public function clear(string $scope, string $identity): void
    {
        $this->db->execute(
            'DELETE FROM rate_events WHERE scope = ? AND identity = ?',
            [$scope, $identity]
        );
    }

    /** @return array{0: int, 1: int} */
    private function policy(string $scope): array
    {
        $limits = App::get()->config('rate_limits', []);
        if (isset($limits[$scope]) && is_array($limits[$scope]) && count($limits[$scope]) === 2) {
            return [(int) $limits[$scope][0], (int) $limits[$scope][1]];
        }

        return [20, 900];
    }
}
