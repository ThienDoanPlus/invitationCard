<?php

declare(strict_types=1);

namespace InvitationCard\Services;

use InvitationCard\Core\App;
use InvitationCard\Models\SettingModel;

/**
 * Cầu nối đẩy ảnh trực tiếp sang Google Drive cá nhân của cặp đôi thông qua Google Apps Script Web App.
 * Giúp máy chủ không tốn dung lượng ổ cứng và không phát sinh chi phí lưu trữ đám mây (0 đồng).
 */
final class GoogleDriveService
{
    public const KEY_PREFIX = 'gdrive:';

    public static function isDriveKey(string $fileKey): bool
    {
        return preg_match('/^gdrive:[A-Za-z0-9_-]{10,120}$/', $fileKey) === 1;
    }

    public static function extractDriveId(string $fileKey): string
    {
        if (!self::isDriveKey($fileKey)) {
            return '';
        }

        return substr($fileKey, strlen(self::KEY_PREFIX));
    }

    public static function extractFolderId(string $input): string
    {
        $raw = trim($input);
        if ($raw === '') {
            return '';
        }
        if (preg_match('#/folders/([A-Za-z0-9_-]{10,120})#', $raw, $m) === 1) {
            return $m[1];
        }
        if (preg_match('/[?&]id=([A-Za-z0-9_-]{10,120})/', $raw, $m) === 1) {
            return $m[1];
        }
        if (preg_match('/^[A-Za-z0-9_-]{10,120}$/', $raw) === 1) {
            return $raw;
        }

        return '';
    }

    public static function normalizeWebhookUrl(string $url): string
    {
        $clean = trim($url);
        if ($clean === '') {
            return '';
        }

        // Bỏ đoạn /u/0/ (phát sinh khi trình duyệt đăng nhập nhiều tài khoản Google)
        return preg_replace('#^(https://script\.google\.com/macros)/u/\d+/(s/)#i', '$1/$2', $clean) ?? $clean;
    }

    public static function isValidWebhookUrl(string $url): bool
    {
        $clean = self::normalizeWebhookUrl($url);
        if ($clean === '' || filter_var($clean, FILTER_VALIDATE_URL) === false) {
            return false;
        }
        $scheme = strtolower((string) (parse_url($clean, PHP_URL_SCHEME) ?? ''));
        $host = strtolower((string) (parse_url($clean, PHP_URL_HOST) ?? ''));
        $path = (string) (parse_url($clean, PHP_URL_PATH) ?? '');

        return $scheme === 'https'
            && $host === 'script.google.com'
            && str_starts_with($path, '/macros/');
    }

    /**
     * Đường dẫn hiển thị ảnh trực tiếp từ CDN chính thức của Google Drive (không qua băng thông máy chủ).
     */
    public static function imageUrl(string $fileKey, string $size = 'm'): string
    {
        $id = self::extractDriveId($fileKey);
        if ($id === '') {
            return '';
        }
        if ($size === 'o') {
            return 'https://drive.google.com/uc?export=view&id=' . rawurlencode($id);
        }
        $width = $size === 't' ? 640 : 1920;

        return 'https://lh3.googleusercontent.com/d/' . rawurlencode($id) . '=w' . $width;
    }

    /**
     * @return array{enabled: bool, webhook_url: string, secret: string, folder_id: string, scope_guest: bool, scope_album: bool, fallback_local: bool}
     */
    public static function config(?SettingModel $settings = null): array
    {
        if ($settings === null) {
            $settings = new SettingModel(App::get()->db());
        }

        $webhook = self::normalizeWebhookUrl($settings->get('gdrive_webhook_url'));
        $secret = trim($settings->get('gdrive_secret'));
        $enabled = $settings->get('gdrive_enabled', '0') === '1'
            && self::isValidWebhookUrl($webhook)
            && $secret !== '';

        return [
            'enabled' => $enabled,
            'webhook_url' => $webhook,
            'secret' => $secret,
            'folder_id' => self::extractFolderId($settings->get('gdrive_folder_id')),
            'scope_guest' => $settings->get('gdrive_scope_guest', '1') === '1',
            'scope_album' => $settings->get('gdrive_scope_album', '1') === '1',
            'fallback_local' => $settings->get('gdrive_fallback_local', '0') === '1',
        ];
    }

    public static function isEnabledFor(string $bucket, ?SettingModel $settings = null): bool
    {
        $cfg = self::config($settings);
        if (!$cfg['enabled']) {
            return false;
        }

        return $bucket === 'guest_photos' ? $cfg['scope_guest'] : $cfg['scope_album'];
    }

    /**
     * Đẩy dữ liệu nhị phân ảnh đã nén lên Google Drive của cặp đôi.
     *
     * @return array{ok: true, file_key: string, file_id: string, size_bytes: int}|array{ok: false, error: string}
     */
    public static function uploadBinary(
        string $binaryData,
        string $filename,
        string $mime,
        string $bucket,
        ?SettingModel $settings = null
    ): array {
        $cfg = self::config($settings);
        if (!$cfg['enabled']) {
            return ['ok' => false, 'error' => 'Google Drive chưa được cấu hình hoặc đang tắt.'];
        }

        $resp = self::postJson($cfg['webhook_url'], [
            'action' => 'upload',
            'token' => $cfg['secret'],
            'bucket' => $bucket === 'guest_photos' ? 'guest_photos' : 'photos',
            'folder_id' => $cfg['folder_id'],
            'filename' => $filename,
            'mime' => $mime,
            'data' => base64_encode($binaryData),
        ], 25);

        if (!$resp['ok']) {
            return ['ok' => false, 'error' => $resp['error']];
        }

        $fileId = trim((string) ($resp['data']['file_id'] ?? ''));
        if (preg_match('/^[A-Za-z0-9_-]{10,120}$/', $fileId) !== 1) {
            return ['ok' => false, 'error' => 'Google Apps Script không trả về mã tệp Drive hợp lệ.'];
        }

        return [
            'ok' => true,
            'file_key' => self::KEY_PREFIX . $fileId,
            'file_id' => $fileId,
            'size_bytes' => (int) ($resp['data']['size_bytes'] ?? strlen($binaryData)),
        ];
    }

    /**
     * Chuyển ảnh vào thùng rác trên Google Drive khi quản trị viên xóa ảnh trên trang cưới.
     */
    public static function deleteFile(string $fileKey, ?SettingModel $settings = null): bool
    {
        $fileId = self::extractDriveId($fileKey);
        if ($fileId === '') {
            return false;
        }
        $cfg = self::config($settings);
        if (!$cfg['enabled']) {
            return false;
        }

        $resp = self::postJson($cfg['webhook_url'], [
            'action' => 'delete',
            'token' => $cfg['secret'],
            'file_id' => $fileId,
        ], 10);

        return $resp['ok'];
    }

    /**
     * Kiểm tra kết nối trực tiếp tới Google Apps Script Web App của cặp đôi.
     *
     * @return array{ok: bool, message: string, folder_name?: string, folder_url?: string}
     */
    public static function testConnection(string $webhookUrl, string $secret, string $folderId = ''): array
    {
        $normalized = self::normalizeWebhookUrl($webhookUrl);
        if (!self::isValidWebhookUrl($normalized)) {
            return [
                'ok' => false,
                'message' => 'URL phải là đường dẫn Google Apps Script hợp lệ (bắt đầu bằng https://script.google.com/macros/...).',
            ];
        }
        if (str_ends_with((string) (parse_url($normalized, PHP_URL_PATH) ?? ''), '/dev')) {
            return [
                'ok' => false,
                'message' => 'Bạn đang dán URL chạy thử (/dev). Vui lòng dùng URL ứng dụng web chính thức kết thúc bằng /exec.',
            ];
        }
        if (trim($secret) === '') {
            return [
                'ok' => false,
                'message' => 'Vui lòng nhập Mã bảo mật (Secret Token) khớp với mã trong Apps Script.',
            ];
        }

        $resp = self::postJson($normalized, [
            'action' => 'ping',
            'token' => trim($secret),
            'folder_id' => self::extractFolderId($folderId),
        ], 12);

        if (!$resp['ok']) {
            return ['ok' => false, 'message' => $resp['error']];
        }

        $folderName = (string) ($resp['data']['folder_name'] ?? 'Google Drive');
        $folderUrl = (string) ($resp['data']['folder_url'] ?? '');

        return [
            'ok' => true,
            'folder_name' => $folderName,
            'folder_url' => $folderUrl,
            'message' => 'Kết nối thành công tới thư mục Google Drive: ' . $folderName,
        ];
    }

    /**
     * Sinh đoạn mã Google Apps Script hoàn chỉnh (Code.gs) sẵn sàng dán vào script.google.com.
     */
    public static function appsScriptTemplate(string $secret, string $folderId = ''): string
    {
        $safeSecret = str_replace(["\\", "'"], ["\\\\", "\\'"], $secret);
        $safeFolder = str_replace(["\\", "'"], ["\\\\", "\\'"], self::extractFolderId($folderId));

        return <<<JS
/**
 * invitationCard - Cầu nối lưu ảnh trực tiếp vào Google Drive của cặp đôi (0 đồng)
 * Hướng dẫn:
 * 1. Dán toàn bộ mã này vào script.google.com -> Lưu dự án.
 * 2. Bấm Triển khai (Deploy) -> Tùy chọn triển khai mới -> Ứng dụng web (Web app).
 * 3. Thực thi dưới tên: Tôi (Me) | Ai có quyền truy cập: Bất kỳ ai (Anyone) -> Triển khai.
 * 4. Sao chép URL ứng dụng web dán vào mục Cài đặt -> Lưu trữ ảnh Google Drive.
 */
const SECRET_TOKEN = '{$safeSecret}';
const DEFAULT_ROOT_FOLDER_ID = '{$safeFolder}';

function doPost(e) {
  try {
    const payload = JSON.parse((e && e.postData && e.postData.contents) ? e.postData.contents : '{}');
    if (!payload.token || payload.token !== SECRET_TOKEN) {
      return jsonOut({ ok: false, error: 'Sai mã bảo mật (Secret Token).' });
    }

    const rootFolder = resolveRootFolder(payload.folder_id || DEFAULT_ROOT_FOLDER_ID);

    if (payload.action === 'ping') {
      return jsonOut({
        ok: true,
        folder_name: rootFolder.getName(),
        folder_url: rootFolder.getUrl()
      });
    }

    if (payload.action === 'upload') {
      const subName = payload.bucket === 'guest_photos'
        ? 'Anh Khach Moi Ky Niem'
        : 'Album Anh Cuoi';
      const targetFolder = getOrCreateSubFolder(rootFolder, subName);
      const bytes = Utilities.base64Decode(payload.data || '');
      const mime = payload.mime || 'image/jpeg';
      const name = payload.filename || ('wedding_' + Date.now() + '.jpg');
      const blob = Utilities.newBlob(bytes, mime, name);
      const file = targetFolder.createFile(blob);
      file.setSharing(DriveApp.Access.ANYONE_WITH_LINK, DriveApp.Permission.VIEW);
      return jsonOut({
        ok: true,
        file_id: file.getId(),
        size_bytes: bytes.length,
        url: 'https://lh3.googleusercontent.com/d/' + file.getId() + '=w1920'
      });
    }

    if (payload.action === 'delete') {
      if (payload.file_id) {
        DriveApp.getFileById(String(payload.file_id)).setTrashed(true);
      }
      return jsonOut({ ok: true });
    }

    return jsonOut({ ok: false, error: 'Hành động không hợp lệ.' });
  } catch (err) {
    return jsonOut({ ok: false, error: 'Lỗi Google Apps Script: ' + err.message });
  }
}

function resolveRootFolder(folderId) {
  if (folderId) {
    return DriveApp.getFolderById(folderId);
  }
  return getOrCreateSubFolder(DriveApp.getRootFolder(), 'InvitationCard - Kho Anh Cuoi');
}

function getOrCreateSubFolder(parent, name) {
  const it = parent.getFoldersByName(name);
  return it.hasNext() ? it.next() : parent.createFolder(name);
}

function jsonOut(obj) {
  return ContentService
    .createTextOutput(JSON.stringify(obj))
    .setMimeType(ContentService.MimeType.JSON);
}
JS;
    }

    /**
     * Gửi JSON POST tới Google Apps Script Web App và xử lý chuyển hướng 302 chuẩn của Google.
     *
     * @param array<string, mixed> $payload
     * @return array{ok: true, data: array<string, mixed>}|array{ok: false, error: string}
     */
    private static function postJson(string $url, array $payload, int $timeout = 20): array
    {
        $jsonBody = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!is_string($jsonBody)) {
            return ['ok' => false, 'error' => 'Không thể đóng gói dữ liệu gửi sang Google Drive.'];
        }

        $body = '';
        $status = 0;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            if ($ch === false) {
                return ['ok' => false, 'error' => 'Không thể khởi tạo kết nối cURL.'];
            }
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $jsonBody,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 5,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_CONNECTTIMEOUT => min(8, $timeout),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json; charset=utf-8',
                    'Accept: application/json',
                ],
                CURLOPT_USERAGENT => 'invitationCard/1.0',
            ]);
            $raw = curl_exec($ch);
            $curlErr = curl_error($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            curl_close($ch);

            if (!is_string($raw)) {
                return ['ok' => false, 'error' => 'Không thể kết nối tới Google Drive (' . ($curlErr ?: 'hết thời gian chờ') . ').'];
            }
            $body = $raw;
        } else {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'timeout' => $timeout,
                    'ignore_errors' => true,
                    'header' => "Content-Type: application/json; charset=utf-8\r\nAccept: application/json\r\n",
                    'content' => $jsonBody,
                ],
            ]);
            $raw = @file_get_contents($url, false, $ctx);
            if (!is_string($raw)) {
                return ['ok' => false, 'error' => 'Không thể kết nối tới Google Drive.'];
            }
            $body = $raw;
            $status = 200;
        }

        $decoded = json_decode($body, true);
        if (!is_array($decoded)) {
            $hint = ($status === 401 || $status === 403 || stripos($body, 'accounts.google.com') !== false)
                ? 'Apps Script chưa bật quyền "Bất kỳ ai (Anyone)" khi triển khai.'
                : 'Google Apps Script trả về phản hồi không phải JSON (HTTP ' . $status . ').';
            return ['ok' => false, 'error' => $hint];
        }

        if (empty($decoded['ok'])) {
            return ['ok' => false, 'error' => (string) ($decoded['error'] ?? 'Google Drive từ chối yêu cầu.')];
        }

        return ['ok' => true, 'data' => $decoded];
    }
}
