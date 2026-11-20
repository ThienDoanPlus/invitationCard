<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Tạo chuỗi dữ liệu chuyển khoản chuẩn VietQR (EMVCo / Napas 247) hoàn toàn ngoại tuyến.
 */
final class VietQrService
{
    public static function buildPayload(string $bankBin, string $accountNumber, int $amount = 0, string $note = ''): string
    {
        $bin = preg_replace('/\D/', '', $bankBin) ?? '';
        $account = preg_replace('/[^0-9A-Za-z]/', '', $accountNumber) ?? '';
        if (strlen($bin) !== 6 || $account === '' || strlen($account) > 19) {
            return '';
        }

        $isCard = ctype_digit($account) && strlen($account) >= 16 && str_starts_with($account, $bin);
        $beneficiary = self::tlv('00', $bin) . self::tlv('01', $account);
        $merchantAccount = self::tlv('00', 'A000000727')
            . self::tlv('01', $beneficiary)
            . self::tlv('02', $isCard ? 'QRIBFTTC' : 'QRIBFTTA');

        $payload = self::tlv('00', '01')
            . self::tlv('01', $amount > 0 ? '12' : '11')
            . self::tlv('38', $merchantAccount)
            . self::tlv('53', '704');

        if ($amount > 0) {
            $payload .= self::tlv('54', (string) $amount);
        }

        $payload .= self::tlv('58', 'VN');

        $cleanNote = self::sanitizeNote($note);
        if ($cleanNote !== '') {
            $payload .= self::tlv('62', self::tlv('08', $cleanNote));
        }

        $payload .= '6304';

        return $payload . self::crc16Ccitt($payload);
    }

    public static function sanitizeNote(string $note): string
    {
        $ascii = SlugService::toAsciiWords($note);
        if (strlen($ascii) > 50) {
            $ascii = substr($ascii, 0, 50);
        }

        return trim($ascii);
    }

    public static function crc16Ccitt(string $data): string
    {
        $crc = 0xFFFF;
        $len = strlen($data);
        for ($i = 0; $i < $len; $i++) {
            $crc ^= ord($data[$i]) << 8;
            for ($b = 0; $b < 8; $b++) {
                $crc = ($crc & 0x8000) !== 0 ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }

    private static function tlv(string $id, string $value): string
    {
        return $id . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT) . $value;
    }
}
