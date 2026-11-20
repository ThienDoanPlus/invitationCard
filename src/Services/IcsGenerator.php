<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Tạo tệp sự kiện lịch chuẩn RFC 5545 (.ics) và liên kết Google Calendar.
 */
final class IcsGenerator
{
    public static function buildEvent(
        string $uid,
        string $title,
        string $date,
        string $startTime,
        string $endTime,
        string $location,
        string $description
    ): string {
        $dtStart = self::formatLocal($date, $startTime);
        $dtEnd = self::formatLocal($date, $endTime !== '' ? $endTime : self::addHours($startTime, 2));
        $dtStamp = gmdate('Ymd\THis\Z');

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//invitationCard//Wedding Calendar//VI',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:' . self::escape($uid) . '@invitationcard.local',
            'DTSTAMP:' . $dtStamp,
            'DTSTART;TZID=Asia/Ho_Chi_Minh:' . $dtStart,
            'DTEND;TZID=Asia/Ho_Chi_Minh:' . $dtEnd,
            'SUMMARY:' . self::escape($title),
            'LOCATION:' . self::escape($location),
            'DESCRIPTION:' . self::escape($description),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", $lines) . "\r\n";
    }

    public static function googleCalendarUrl(
        string $title,
        string $date,
        string $startTime,
        string $endTime,
        string $location,
        string $description
    ): string {
        $start = self::formatLocal($date, $startTime);
        $end = self::formatLocal($date, $endTime !== '' ? $endTime : self::addHours($startTime, 2));

        return 'https://calendar.google.com/calendar/render?' . http_build_query([
            'action' => 'TEMPLATE',
            'text' => $title,
            'dates' => $start . '/' . $end,
            'ctz' => 'Asia/Ho_Chi_Minh',
            'location' => $location,
            'details' => $description,
        ]);
    }

    private static function formatLocal(string $date, string $time): string
    {
        $d = preg_replace('/\D/', '', $date) ?? '';
        $t = preg_replace('/\D/', '', $time) ?? '0900';
        if (strlen($d) !== 8) {
            $d = date('Ymd');
        }
        $t = str_pad(substr($t, 0, 4), 4, '0');

        return $d . 'T' . $t . '00';
    }

    private static function addHours(string $time, int $hours): string
    {
        if (!preg_match('/^(\d{1,2}):(\d{2})$/', $time, $m)) {
            return '12:00';
        }
        $h = ((int) $m[1] + $hours) % 24;

        return sprintf('%02d:%s', $h, $m[2]);
    }

    private static function escape(string $text): string
    {
        $text = str_replace(['\\', ';', ',', "\r\n", "\n"], ['\\\\', '\;', '\,', '\n', '\n'], $text);

        return $text;
    }
}
