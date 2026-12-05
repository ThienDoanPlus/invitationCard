<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\GuestPhotoModel;
use InvitationCard\Models\InviteModel;
use InvitationCard\Models\WishModel;
use InvitationCard\Services\ImageService;
use InvitationCard\Services\RateLimiter;
use InvitationCard\Services\SanitizerService;

/**
 * Xử lý tương tác công khai của khách mời: RSVP, sổ lời chúc và tải tối đa 5 ảnh/lần vào GuestPhoto.
 */
final class GuestController extends Controller
{
    private const MAX_BATCH_FILES = 5;
    private const GUEST_MAX_MB = 10;

    public function rsvp(): void
    {
        $this->requireCsrf();
        if ($this->settings->get('rsvp_enabled', '1') !== '1') {
            $this->fail('Tính năng xác nhận tham dự hiện đang tạm đóng.', 403);
        }

        if ($this->request->input('website_hp') !== '') {
            $this->succeed('Đã ghi nhận phản hồi của bạn.');
        }

        $limiter = new RateLimiter($this->app->db());
        $ip = $this->request->ip();
        if (!$limiter->allowed('rsvp', $ip)) {
            $this->fail('Bạn đã gửi quá nhiều lần trong một giờ. Vui lòng thử lại sau.', 429);
        }

        $inviteId = (int) $this->request->input('invite_id', '0');
        $name = SanitizerService::cleanText($this->request->rawInput('name'), 80);
        $status = $this->request->input('status');
        if (!in_array($status, ['yes', 'no'], true)) {
            $this->fail('Vui lòng chọn trạng thái tham dự.', 422);
        }

        $inviteModel = new InviteModel($this->app->db());
        $existing = $inviteId > 0 ? $inviteModel->find($inviteId) : null;
        if ($existing === null && $name === '') {
            $this->fail('Vui lòng nhập họ tên của bạn.', 422);
        }

        $cleanMessage = SanitizerService::cleanText($this->request->rawInput('message'), 400);
        $savedId = $inviteModel->recordRsvp([
            'invite_id' => $existing ? (int) $existing['id'] : 0,
            'name' => $existing ? (string) $existing['name'] : $name,
            'phone' => SanitizerService::cleanText($this->request->rawInput('phone'), 24),
            'side' => $this->request->input('side', 'groom'),
            'status' => $status,
            'guests' => (int) $this->request->input('guests', '1'),
            'event_choice' => $this->request->input('event_choice', 'both'),
            'dietary' => $this->request->input('dietary', 'normal'),
            'dietary_note' => SanitizerService::cleanText($this->request->rawInput('dietary_note'), 160),
            'message' => $cleanMessage,
        ]);

        if ($cleanMessage !== '' && $this->settings->get('wishes_enabled', '1') === '1') {
            $wishModel = new WishModel($this->app->db());
            $wishStatus = $this->settings->get('wishes_approval', '0') === '1' ? 'pending' : 'approved';
            $senderName = $existing ? trim((string) $existing['salutation'] . ' ' . (string) $existing['name']) : $name;
            $wishModel->create($senderName, 'Khách mời RSVP', $cleanMessage, $wishStatus, $ip, $savedId);
        }

        $limiter->hit('rsvp', $ip);
        $reply = $status === 'yes'
            ? 'Cảm ơn bạn đã xác nhận tham dự. Gia đình rất hân hạnh được đón tiếp.'
            : 'Cảm ơn bạn đã phản hồi và gửi lời chúc tới hai gia đình.';
        $this->succeed($reply);
    }

    public function wish(): void
    {
        $this->requireCsrf();
        if ($this->settings->get('wishes_enabled', '1') !== '1') {
            $this->fail('Sổ lời chúc hiện đang tạm đóng.', 403);
        }

        if ($this->request->input('website_hp') !== '') {
            $this->succeed('Đã gửi lời chúc thành công.');
        }

        $limiter = new RateLimiter($this->app->db());
        $ip = $this->request->ip();
        if (!$limiter->allowed('wish', $ip)) {
            $this->fail('Bạn đã gửi quá nhiều lời chúc trong thời gian ngắn. Vui lòng thử lại sau.', 429);
        }

        $name = SanitizerService::cleanText($this->request->rawInput('name'), 80);
        $relation = SanitizerService::cleanText($this->request->rawInput('relation'), 60);
        $message = SanitizerService::cleanText($this->request->rawInput('message'), 600);
        if ($name === '' || $message === '') {
            $this->fail('Vui lòng nhập tên và nội dung lời chúc.', 422);
        }

        $needsApproval = $this->settings->get('wishes_approval', '0') === '1';
        $wishModel = new WishModel($this->app->db());
        $id = $wishModel->create(
            $name,
            $relation,
            $message,
            $needsApproval ? 'pending' : 'approved',
            $ip
        );
        $limiter->hit('wish', $ip);

        $msg = $needsApproval
            ? 'Lời chúc đã được gửi và sẽ hiển thị sau khi gia chủ duyệt.'
            : 'Cảm ơn bạn đã gửi lời chúc tốt đẹp tới cô dâu và chú rể.';

        if ($this->request->isAjax()) {
            Response::json([
                'ok' => true,
                'message' => $msg,
                'pending' => $needsApproval,
                'wish' => [
                    'id' => $id,
                    'name' => $name,
                    'relation' => $relation,
                    'message' => $message,
                    'created_at' => date('d/m/Y H:i'),
                ],
            ]);
        }

        $this->app->session()->flash('success', $msg);
        Response::redirect($this->app->publicHomePath() . '#loi-chuc');
    }

    public function uploadPage(): void
    {
        $enabled = $this->settings->get('guest_upload_enabled', '1') === '1';
        $guestPhotoModel = new GuestPhotoModel($this->app->db());

        $this->view('public/upload', [
            'title' => 'Gửi ảnh kỷ niệm ngày cưới',
            'enabled' => $enabled,
            'recentPhotos' => $guestPhotoModel->approved(24),
            'theme' => $this->settings->get('theme', 'hoang-kim'),
        ], 'public');
    }

    public function upload(): void
    {
        $this->requireCsrf();
        if ($this->settings->get('guest_upload_enabled', '1') !== '1') {
            $this->fail('Tính năng gửi ảnh khách mời đang tạm đóng.', 403);
        }

        $limiter = new RateLimiter($this->app->db());
        $ip = $this->request->ip();
        if (!$limiter->allowed('guest_upload', $ip)) {
            $this->fail('Bạn đã gửi vượt quá 20 ảnh trong 10 phút. Vui lòng thử lại sau.', 429);
        }

        $files = $this->request->file('photos') ?? $this->request->file('photo');
        if ($files === null || !isset($files['tmp_name'])) {
            $this->fail('Vui lòng chọn từ 1 đến 5 tệp hình ảnh hợp lệ.', 400);
        }

        $tmpList = is_array($files['tmp_name']) ? $files['tmp_name'] : [$files['tmp_name']];
        $nameList = is_array($files['name']) ? $files['name'] : [$files['name']];
        $errList = is_array($files['error']) ? $files['error'] : [$files['error']];

        if (count($tmpList) > self::MAX_BATCH_FILES) {
            $this->fail('Mỗi lần chỉ được tải tối đa ' . self::MAX_BATCH_FILES . ' ảnh.', 400);
        }

        $guestName = SanitizerService::cleanText($this->request->rawInput('guest_name', 'Khách mời'), 80) ?: 'Khách mời';
        $caption = SanitizerService::cleanText($this->request->rawInput('caption'), 200);
        $needsApproval = $this->settings->get('guest_upload_approval', '0') === '1';

        $guestPhotoModel = new GuestPhotoModel($this->app->db());
        $uploaded = [];
        $lastError = 'Tệp tải lên không phải hình ảnh hợp lệ.';
        $lastCode = 400;

        foreach ($tmpList as $idx => $tmpPath) {
            if (!$limiter->allowed('guest_upload', $ip)) {
                $lastError = 'Đã đạt giới hạn 20 ảnh mỗi 10 phút.';
                $lastCode = 429;
                break;
            }
            if (($errList[$idx] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }
            $processed = ImageService::processUpload((string) $tmpPath, self::GUEST_MAX_MB, 'guest_photos', true);
            if (!$processed['ok']) {
                $lastError = $processed['error'];
                $lastCode = $processed['code'];
                continue;
            }
            $guestPhotoModel->create([
                'file_key' => $processed['file_key'],
                'ext' => $processed['ext'],
                'orig_name' => SanitizerService::cleanText((string) ($nameList[$idx] ?? ''), 140),
                'width' => $processed['width'],
                'height' => $processed['height'],
                'size_bytes' => $processed['size_bytes'],
                'guest_name' => $guestName,
                'caption' => $caption,
                'status' => $needsApproval ? 'pending' : 'approved',
                'uploader_ip' => $ip,
            ]);
            $limiter->hit('guest_upload', $ip);
            $uploaded[] = ImageService::url($processed['file_key'], 't', $processed['ext'], 'guest_photos');
        }

        if ($uploaded === []) {
            $this->fail($lastError, $lastCode);
        }

        $msg = $needsApproval
            ? 'Đã gửi ' . count($uploaded) . ' ảnh và đang chờ gia chủ duyệt hiển thị.'
            : 'Cảm ơn bạn đã chia sẻ ' . count($uploaded) . ' khoảnh khắc đẹp cùng gia đình.';

        if ($this->request->isAjax()) {
            Response::json(['ok' => true, 'message' => $msg, 'thumbs' => $uploaded]);
        }

        $this->app->session()->flash('success', $msg);
        Response::redirect($this->tenantUrl('gui-anh'));
    }

    private function succeed(string $message): never
    {
        if ($this->request->isAjax()) {
            Response::json(['ok' => true, 'message' => $message]);
        }
        $this->app->session()->flash('success', $message);
        Response::redirect($this->app->publicHomePath());
    }

    private function fail(string $error, int $status = 400): never
    {
        if ($this->request->isAjax()) {
            Response::json(['ok' => false, 'error' => $error], $status);
        }
        $this->app->session()->flash('error', $error);
        Response::redirect($this->request->path());
    }
}
