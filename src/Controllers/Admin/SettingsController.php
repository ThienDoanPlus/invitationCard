<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\UserModel;
use InvitationCard\Services\GoogleDriveService;
use InvitationCard\Services\Localization;
use InvitationCard\Services\MusicCatalogService;
use InvitationCard\Services\SanitizerService;
use InvitationCard\Services\SiteConfigService;
use InvitationCard\Services\TenantService;

/**
 * Cài đặt thông tin lễ cưới, tài khoản VietQR, nhạc nền, bảo mật mật khẩu và sao lưu dữ liệu.
 */
final class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $draft = $siteConfig->draft();

        $localTracks = MusicCatalogService::localTracks();
        $uploadedTracks = MusicCatalogService::uploadedTracks($this->settings);
        $rawMusicPreset = (string) ($draft['music_preset'] ?? $this->settings->get('music_preset', MusicCatalogService::defaultKey()));
        $activeTrack = MusicCatalogService::resolveActive(
            $rawMusicPreset,
            $this->settings->get('music_file'),
            $this->settings->get('music_title'),
            $uploadedTracks
        );

        $gdriveSecret = trim($this->settings->get('gdrive_secret'));
        if ($gdriveSecret === '') {
            $gdriveSecret = 'ic_' . bin2hex(random_bytes(16));
            $this->settings->set('gdrive_secret', $gdriveSecret);
        }
        $gdriveConfig = GoogleDriveService::config($this->settings);
        $gdriveConfig['secret'] = $gdriveSecret;

        $this->view('admin/settings', [
            'title' => 'Cài đặt hệ thống',
            'activeNav' => 'settings',
            'themes' => $this->app->config('themes', []),
            'cardStyles' => $this->app->config('card_styles', []),
            'banks' => $this->app->config('banks', []),
            'events' => (array) ($draft['events'] ?? []),
            'stories' => (array) ($draft['stories'] ?? []),
            'supportedLangs' => Localization::SUPPORTED,
            'localTracks' => $localTracks,
            'builtinTracks' => MusicCatalogService::BUILTIN_TRACKS,
            'popularTracks' => MusicCatalogService::popularTracks(),
            'uploadedTracks' => $uploadedTracks,
            'activeTrack' => $activeTrack,
            'gdrive' => $gdriveConfig,
            'gdriveScript' => GoogleDriveService::appsScriptTemplate($gdriveSecret, $gdriveConfig['folder_id']),
        ], 'admin');
    }

    public function save(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $banks = $this->app->config('banks', []);
        $groomBin = $this->request->input('gift_groom_bank_bin');
        $brideBin = $this->request->input('gift_bride_bank_bin');
        $defaultLang = $this->request->input('default_lang', 'vi');
        if (!isset(Localization::SUPPORTED[$defaultLang])) {
            $defaultLang = 'vi';
        }

        $groomName = SanitizerService::cleanText($this->request->rawInput('groom_name', 'Nguyễn Tuấn Kiệt'), 80) ?: 'Nguyễn Tuấn Kiệt';
        $brideName = SanitizerService::cleanText($this->request->rawInput('bride_name', 'Nguyễn Thị Thanh Thúy'), 80) ?: 'Nguyễn Thị Thanh Thúy';
        $isPublished = $this->request->input('is_published') === '1' ? '1' : '0';

        $pairs = [
            'groom_name' => $groomName,
            'bride_name' => $brideName,
            'groom_parents' => SanitizerService::cleanText($this->request->rawInput('groom_parents'), 140),
            'bride_parents' => SanitizerService::cleanText($this->request->rawInput('bride_parents'), 140),
            'groom_bio' => SanitizerService::cleanText($this->request->rawInput('groom_bio'), 300),
            'bride_bio' => SanitizerService::cleanText($this->request->rawInput('bride_bio'), 300),
            'wedding_date' => SanitizerService::cleanText($this->request->rawInput('wedding_date'), 20),
            'wedding_time' => SanitizerService::cleanText($this->request->rawInput('wedding_time'), 10),
            'hero_subtitle' => SanitizerService::cleanText($this->request->rawInput('hero_subtitle'), 240),
            'opening_quote' => SanitizerService::cleanText($this->request->rawInput('opening_quote'), 300),
            'closing_note' => SanitizerService::cleanText($this->request->rawInput('closing_note'), 300),
            'theme' => $this->request->input('theme', 'hoang-kim'),
            'card_style' => $this->request->input('card_style', 'wax-seal'),
            'default_lang' => $defaultLang,
            'is_published' => $isPublished,
            'invite_card_enabled' => $this->request->input('invite_card_enabled') === '1' ? '1' : '0',
            'rsvp_enabled' => $this->request->input('rsvp_enabled') === '1' ? '1' : '0',
            'wishes_enabled' => $this->request->input('wishes_enabled') === '1' ? '1' : '0',
            'wishes_approval' => $this->request->input('wishes_approval') === '1' ? '1' : '0',
            'guest_upload_enabled' => $this->request->input('guest_upload_enabled') === '1' ? '1' : '0',
            'guest_upload_approval' => $this->request->input('guest_upload_approval') === '1' ? '1' : '0',
            'album_download_enabled' => $this->request->input('album_download_enabled') === '1' ? '1' : '0',
            'slideshow_enabled' => $this->request->input('slideshow_enabled') === '1' ? '1' : '0',
            'gift_enabled' => $this->request->input('gift_enabled') === '1' ? '1' : '0',
            'gift_title' => SanitizerService::cleanText($this->request->rawInput('gift_title', 'Hộp Mừng Cưới'), 80),
            'gift_note' => SanitizerService::cleanText($this->request->rawInput('gift_note'), 400),
            'gift_groom_bank_bin' => isset($banks[$groomBin]) ? $groomBin : '',
            'gift_groom_bank_name' => (string) ($banks[$groomBin] ?? ''),
            'gift_groom_account' => preg_replace('/[^0-9A-Za-z]/', '', $this->request->input('gift_groom_account')) ?? '',
            'gift_groom_holder' => strtoupper(SanitizerService::cleanText($this->request->rawInput('gift_groom_holder'), 80)),
            'gift_groom_branch' => SanitizerService::cleanText($this->request->rawInput('gift_groom_branch'), 80),
            'gift_bride_bank_bin' => isset($banks[$brideBin]) ? $brideBin : '',
            'gift_bride_bank_name' => (string) ($banks[$brideBin] ?? ''),
            'gift_bride_account' => preg_replace('/[^0-9A-Za-z]/', '', $this->request->input('gift_bride_account')) ?? '',
            'gift_bride_holder' => strtoupper(SanitizerService::cleanText($this->request->rawInput('gift_bride_holder'), 80)),
            'gift_bride_branch' => SanitizerService::cleanText($this->request->rawInput('gift_bride_branch'), 80),
        ];

        $sitePassMode = $this->request->input('site_password_mode', 'keep');
        if ($sitePassMode === 'off') {
            $pairs['site_password_hash'] = '';
        } elseif ($sitePassMode === 'set') {
            $newSitePw = $this->request->rawInput('site_password');
            if (mb_strlen($newSitePw) >= 4) {
                $pairs['site_password_hash'] = password_hash($newSitePw, PASSWORD_DEFAULT);
            }
        }

        $this->settings->setMany($pairs);

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $draft = $siteConfig->draft();
        foreach (['groom_name', 'bride_name', 'groom_parents', 'bride_parents', 'groom_bio', 'bride_bio', 'wedding_date', 'wedding_time', 'hero_subtitle', 'opening_quote', 'closing_note', 'theme', 'card_style', 'gift_title', 'gift_note'] as $syncKey) {
            $draft[$syncKey] = $pairs[$syncKey];
        }
        $draft['blocks']['rsvp_wishes'] = $pairs['rsvp_enabled'] === '1' || $pairs['wishes_enabled'] === '1';
        $draft['blocks']['guest_photos'] = $pairs['guest_upload_enabled'] === '1';
        $draft['blocks']['gift'] = $pairs['gift_enabled'] === '1';
        $siteConfig->saveDraft($draft);
        if ($isPublished === '1') {
            $siteConfig->publish();
        }

        $this->app->session()->flash('success', 'Đã lưu toàn bộ cài đặt trang cưới.');
        Response::redirect('/admin/settings');
    }

    public function uploadMusic(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        if ($this->request->input('remove_music') === '1') {
            $old = $this->settings->get('music_file');
            if ($old !== '') {
                @unlink($this->app->basePath('storage/uploads/media/' . basename($old)));
            }
            $this->settings->setMany(['music_file' => '', 'music_title' => '']);
            $this->app->session()->flash('success', 'Đã gỡ bỏ nhạc nền.');
            Response::redirect('/admin/settings#nhac-nen');
        }

        $file = $this->request->file('music');
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->app->session()->flash('error', 'Vui lòng chọn tệp nhạc MP3, M4A hoặc OGG (tối đa 20 MB).');
            Response::redirect('/admin/settings#nhac-nen');
        }

        if ((int) ($file['size'] ?? 0) > 20 * 1024 * 1024) {
            $this->app->session()->flash('error', 'Tệp nhạc vượt quá dung lượng tối đa 20 MB.');
            Response::redirect('/admin/settings#nhac-nen');
        }

        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, ['mp3', 'm4a', 'ogg'], true)) {
            $this->app->session()->flash('error', 'Chỉ hỗ trợ định dạng âm thanh MP3, M4A hoặc OGG.');
            Response::redirect('/admin/settings#nhac-nen');
        }

        $dir = $this->app->basePath('storage/uploads/media');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $fileName = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file((string) $file['tmp_name'], $dir . '/' . $fileName)) {
            $this->app->session()->flash('error', 'Không thể lưu tệp nhạc lên máy chủ.');
            Response::redirect('/admin/settings#nhac-nen');
        }

        $title = SanitizerService::cleanText($this->request->rawInput('music_title'), 100)
            ?: SanitizerService::cleanText(pathinfo((string) $file['name'], PATHINFO_FILENAME), 100);
        $uploaded = MusicCatalogService::uploadedTracks($this->settings);
        $newId = substr($fileName, 0, 12);
        $uploaded[] = [
            'id' => $newId,
            'file' => $fileName,
            'title' => $title,
            'popular_slug' => '',
        ];
        MusicCatalogService::saveUploadedTracks($this->settings, $uploaded);
        $presetKey = 'upload:' . $newId;
        $this->settings->setMany([
            'music_file' => $fileName,
            'music_title' => $title,
            'music_preset' => $presetKey,
        ]);
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $siteConfig->patchDraft(['music_preset' => $presetKey]);

        $this->app->session()->flash('success', 'Đã tải lên và kích hoạt nhạc nền mới.');
        Response::redirect('/admin/settings#nhac-nen');
    }

    public function changePassword(): void
    {
        $admin = $this->requireAdmin();
        $this->requireCsrf();

        $current = $this->request->rawInput('current_password');
        $new = $this->request->rawInput('new_password');
        $confirm = $this->request->rawInput('confirm_password');

        if (!password_verify($current, (string) $admin['password_hash'])) {
            $this->app->session()->flash('error', 'Mật khẩu hiện tại không chính xác.');
            Response::redirect('/admin/settings#bao-mat');
        }
        if (mb_strlen($new) < 8) {
            $this->app->session()->flash('error', 'Mật khẩu mới phải có ít nhất 8 ký tự.');
            Response::redirect('/admin/settings#bao-mat');
        }
        if ($new !== $confirm) {
            $this->app->session()->flash('error', 'Xác nhận mật khẩu mới không khớp.');
            Response::redirect('/admin/settings#bao-mat');
        }

        $userModel = new UserModel($this->app->masterDb());
        $userModel->updatePassword((int) $admin['id'], $new);
        $updated = $userModel->find((int) $admin['id']);
        $session = $this->app->session();
        $session->regenerate();
        $session->set('admin_sv', (int) ($updated['session_version'] ?? 1));

        $this->app->session()->flash('success', 'Đã đổi mật khẩu quản trị thành công. Các phiên đăng nhập khác đã được đăng xuất.');
        Response::redirect('/admin/settings#bao-mat');
    }

    public function updateSlug(): void
    {
        $admin = $this->requireAdmin();
        $this->requireCsrf();

        $rawSlug = trim($this->request->input('wedding_slug'));
        $result = TenantService::renameSlug($this->app, (int) $admin['id'], $rawSlug);
        if (!$result['ok']) {
            $this->app->session()->flash('error', (string) ($result['error'] ?? 'Không thể cập nhật đường dẫn thiệp cưới.'));
            Response::redirect('/admin/settings#duong-dan-rieng');
        }

        $newSlug = (string) ($result['wedding']['slug'] ?? '');
        $this->app->session()->flash('success', 'Đã cập nhật đường dẫn thiệp cưới riêng thành: ' . $this->request->baseUrl() . '/w/' . $newSlug);
        Response::redirect('/admin/settings#duong-dan-rieng');
    }

    public function backupDb(): void
    {
        $this->requireAdmin();
        $db = $this->app->db();
        if ($db->driver() !== 'sqlite') {
            $this->app->session()->flash('error', 'Tính năng tải bản sao trực tiếp chỉ hỗ trợ SQLite.');
            Response::redirect('/admin/settings#sao-luu');
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'ic_bak_') . '.db';
        try {
            $db->pdo()->exec("VACUUM INTO '" . str_replace("'", "''", $tmpFile) . "'");
            $data = (string) file_get_contents($tmpFile);
            @unlink($tmpFile);
        } catch (\Throwable) {
            $data = (string) file_get_contents($db->sqlitePath());
        }

        $slugPart = $this->app->tenantSlug() !== '' ? '-' . $this->app->tenantSlug() : '';
        Response::downloadContent($data, 'invitationCard' . $slugPart . '-backup-' . date('Ymd-His') . '.db', 'application/octet-stream');
    }

    public function saveGoogleDrive(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $enabled = $this->request->input('gdrive_enabled') === '1';
        $webhookUrl = GoogleDriveService::normalizeWebhookUrl($this->request->rawInput('gdrive_webhook_url'));
        $secret = trim($this->request->rawInput('gdrive_secret'));
        $folderRaw = trim($this->request->rawInput('gdrive_folder_id'));
        $folderId = GoogleDriveService::extractFolderId($folderRaw);
        $scopeGuest = $this->request->input('gdrive_scope_guest') === '1' ? '1' : '0';
        $scopeAlbum = $this->request->input('gdrive_scope_album') === '1' ? '1' : '0';
        $fallbackLocal = $this->request->input('gdrive_fallback_local') === '1' ? '1' : '0';

        if ($secret === '') {
            $secret = 'ic_' . bin2hex(random_bytes(16));
        }

        if ($enabled && !GoogleDriveService::isValidWebhookUrl($webhookUrl)) {
            $this->app->session()->flash('error', 'URL Google Apps Script chưa hợp lệ (phải bắt đầu bằng https://script.google.com/macros/...).');
            Response::redirect('/admin/settings#luu-tru-anh');
        }

        $this->settings->setMany([
            'gdrive_enabled' => $enabled ? '1' : '0',
            'gdrive_webhook_url' => $webhookUrl,
            'gdrive_secret' => $secret,
            'gdrive_folder_id' => $folderId,
            'gdrive_scope_guest' => $scopeGuest,
            'gdrive_scope_album' => $scopeAlbum,
            'gdrive_fallback_local' => $fallbackLocal,
        ]);

        $msg = $enabled
            ? 'Đã bật chế độ đẩy ảnh trực tiếp sang Google Drive của cặp đôi (0 MB lưu trên máy chủ).'
            : 'Đã lưu cấu hình Google Drive (hiện đang ở chế độ lưu trên máy chủ).';
        $this->app->session()->flash('success', $msg);
        Response::redirect('/admin/settings#luu-tru-anh');
    }

    public function testGoogleDrive(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $webhookUrl = trim($this->request->rawInput('gdrive_webhook_url'));
        $secret = trim($this->request->rawInput('gdrive_secret'));
        $folderId = trim($this->request->rawInput('gdrive_folder_id'));

        $result = GoogleDriveService::testConnection($webhookUrl, $secret, $folderId);
        Response::json($result, $result['ok'] ? 200 : 422);
    }
}
