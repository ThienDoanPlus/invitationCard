<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\UserModel;

/**
 * Cài đặt thông tin lễ cưới, tài khoản VietQR, nhạc nền, bảo mật mật khẩu và sao lưu dữ liệu.
 */
final class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $this->view('admin/settings', [
            'title' => 'Cài đặt hệ thống',
            'activeNav' => 'settings',
            'themes' => $this->app->config('themes', []),
            'cardStyles' => $this->app->config('card_styles', []),
            'banks' => $this->app->config('banks', []),
            'events' => $this->settings->events(),
            'stories' => $this->settings->stories(),
        ], 'admin');
    }

    public function save(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $banks = $this->app->config('banks', []);
        $groomBin = $this->request->input('gift_groom_bank_bin');
        $brideBin = $this->request->input('gift_bride_bank_bin');

        $pairs = [
            'groom_name' => mb_substr($this->request->input('groom_name', 'Nguyễn Thiện Đoan'), 0, 80),
            'bride_name' => mb_substr($this->request->input('bride_name', 'Nguyễn Thị Tuyết Anh'), 0, 80),
            'groom_parents' => mb_substr($this->request->input('groom_parents'), 0, 140),
            'bride_parents' => mb_substr($this->request->input('bride_parents'), 0, 140),
            'groom_bio' => mb_substr($this->request->input('groom_bio'), 0, 300),
            'bride_bio' => mb_substr($this->request->input('bride_bio'), 0, 300),
            'wedding_date' => $this->request->input('wedding_date'),
            'wedding_time' => $this->request->input('wedding_time'),
            'hero_subtitle' => mb_substr($this->request->input('hero_subtitle'), 0, 240),
            'opening_quote' => mb_substr($this->request->input('opening_quote'), 0, 300),
            'closing_note' => mb_substr($this->request->input('closing_note'), 0, 300),
            'theme' => $this->request->input('theme', 'ivory-gold'),
            'card_style' => $this->request->input('card_style', 'wax-seal'),
            'default_lang' => in_array($this->request->input('default_lang', 'vi'), ['vi', 'en'], true) ? $this->request->input('default_lang', 'vi') : 'vi',
            'is_published' => $this->request->input('is_published') === '1' ? '1' : '0',
            'invite_card_enabled' => $this->request->input('invite_card_enabled') === '1' ? '1' : '0',
            'rsvp_enabled' => $this->request->input('rsvp_enabled') === '1' ? '1' : '0',
            'wishes_enabled' => $this->request->input('wishes_enabled') === '1' ? '1' : '0',
            'wishes_approval' => $this->request->input('wishes_approval') === '1' ? '1' : '0',
            'guest_upload_enabled' => $this->request->input('guest_upload_enabled') === '1' ? '1' : '0',
            'guest_upload_approval' => $this->request->input('guest_upload_approval') === '1' ? '1' : '0',
            'album_download_enabled' => $this->request->input('album_download_enabled') === '1' ? '1' : '0',
            'slideshow_enabled' => $this->request->input('slideshow_enabled') === '1' ? '1' : '0',
            'gift_enabled' => $this->request->input('gift_enabled') === '1' ? '1' : '0',
            'gift_title' => mb_substr($this->request->input('gift_title', 'Hộp Mừng Cưới'), 0, 80),
            'gift_note' => mb_substr($this->request->input('gift_note'), 0, 400),
            'gift_groom_bank_bin' => isset($banks[$groomBin]) ? $groomBin : '',
            'gift_groom_bank_name' => (string) ($banks[$groomBin] ?? ''),
            'gift_groom_account' => preg_replace('/[^0-9A-Za-z]/', '', $this->request->input('gift_groom_account')) ?? '',
            'gift_groom_holder' => strtoupper(mb_substr($this->request->input('gift_groom_holder'), 0, 80)),
            'gift_groom_branch' => mb_substr($this->request->input('gift_groom_branch'), 0, 80),
            'gift_bride_bank_bin' => isset($banks[$brideBin]) ? $brideBin : '',
            'gift_bride_bank_name' => (string) ($banks[$brideBin] ?? ''),
            'gift_bride_account' => preg_replace('/[^0-9A-Za-z]/', '', $this->request->input('gift_bride_account')) ?? '',
            'gift_bride_holder' => strtoupper(mb_substr($this->request->input('gift_bride_holder'), 0, 80)),
            'gift_bride_branch' => mb_substr($this->request->input('gift_bride_branch'), 0, 80),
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

        $old = $this->settings->get('music_file');
        if ($old !== '') {
            @unlink($dir . '/' . basename($old));
        }

        $title = $this->request->input('music_title') ?: pathinfo((string) $file['name'], PATHINFO_FILENAME);
        $this->settings->setMany([
            'music_file' => $fileName,
            'music_title' => mb_substr($title, 0, 80),
        ]);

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

        $userModel = new UserModel($this->app->db());
        $userModel->updatePassword((int) $admin['id'], $new);
        $updated = $userModel->find((int) $admin['id']);
        $session = $this->app->session();
        $session->regenerate();
        $session->set('admin_sv', (int) ($updated['session_version'] ?? 1));

        $this->app->session()->flash('success', 'Đã đổi mật khẩu quản trị thành công. Các phiên đăng nhập khác đã được đăng xuất.');
        Response::redirect('/admin/settings#bao-mat');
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

        Response::downloadContent($data, 'invitationCard-backup-' . date('Ymd-His') . '.db', 'application/octet-stream');
    }
}
