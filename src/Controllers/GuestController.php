<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\AlbumModel;
use InvitationCard\Models\InviteModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Models\WishModel;
use InvitationCard\Services\ImageService;
use InvitationCard\Services\RateLimiter;

/**
 * Xử lý các tương tác công khai của khách mời: xác nhận tham dự, gửi lời chúc và tải ảnh kỷ niệm.
 */
final class GuestController extends Controller
{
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
        $name = $this->request->input('name');
        $status = $this->request->input('status');
        if (!in_array($status, ['yes', 'no'], true)) {
            $this->fail('Vui lòng chọn trạng thái tham dự.', 422);
        }

        $inviteModel = new InviteModel($this->app->db());
        $existing = $inviteId > 0 ? $inviteModel->find($inviteId) : null;
        if ($existing === null && $name === '') {
            $this->fail('Vui lòng nhập họ tên của bạn.', 422);
        }

        $savedId = $inviteModel->recordRsvp([
            'invite_id' => $existing ? (int) $existing['id'] : 0,
            'name' => $existing ? (string) $existing['name'] : $name,
            'phone' => $this->request->input('phone'),
            'side' => $this->request->input('side', 'groom'),
            'status' => $status,
            'guests' => (int) $this->request->input('guests', '1'),
            'event_choice' => $this->request->input('event_choice', 'both'),
            'dietary' => $this->request->input('dietary', 'normal'),
            'dietary_note' => $this->request->input('dietary_note'),
            'message' => $this->request->input('message'),
        ]);

        $message = $this->request->input('message');
        if ($message !== '' && $this->settings->get('wishes_enabled', '1') === '1') {
            $wishModel = new WishModel($this->app->db());
            $wishStatus = $this->settings->get('wishes_approval', '0') === '1' ? 'pending' : 'approved';
            $senderName = $existing ? trim((string) $existing['salutation'] . ' ' . (string) $existing['name']) : $name;
            $wishModel->create($senderName, 'Khách mời RSVP', $message, $wishStatus, $ip, $savedId);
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

        $name = $this->request->input('name');
        $relation = $this->request->input('relation');
        $message = $this->request->input('message');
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
        Response::redirect('/#loi-chuc');
    }

    public function uploadPage(): void
    {
        $enabled = $this->settings->get('guest_upload_enabled', '1') === '1';
        $albumModel = new AlbumModel($this->app->db());
        $album = $albumModel->guestUploadAlbum();
        $photoModel = new PhotoModel($this->app->db());

        $this->view('public/upload', [
            'title' => 'Gửi ảnh kỷ niệm ngày cưới',
            'enabled' => $enabled && $album !== null,
            'album' => $album,
            'recentPhotos' => $album ? array_slice($photoModel->byAlbum((int) $album['id'], true), 0, 12) : [],
            'theme' => $this->settings->get('theme', 'ivory-gold'),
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
            $this->fail('Bạn đã tải quá số lượng ảnh cho phép trong một giờ.', 429);
        }

        $albumModel = new AlbumModel($this->app->db());
        $album = $albumModel->guestUploadAlbum();
        if ($album === null) {
            $this->fail('Chưa có album tiếp nhận ảnh từ khách mời.', 404);
        }

        $file = $this->request->file('photo');
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->fail('Vui lòng chọn một tệp hình ảnh hợp lệ.', 422);
        }

        $maxMb = (int) $this->app->config('app.upload_max_mb', 25);
        $processed = ImageService::processUpload((string) $file['tmp_name'], $maxMb);
        if (!$processed['ok']) {
            $this->fail($processed['error'], 422);
        }

        $needsApproval = $this->settings->get('guest_upload_approval', '0') === '1';
        $photoModel = new PhotoModel($this->app->db());
        $photoModel->create([
            'album_id' => (int) $album['id'],
            'file_key' => $processed['file_key'],
            'ext' => $processed['ext'],
            'orig_name' => (string) ($file['name'] ?? ''),
            'width' => $processed['width'],
            'height' => $processed['height'],
            'size_bytes' => $processed['size_bytes'],
            'caption' => $this->request->input('caption'),
            'status' => $needsApproval ? 'pending' : 'approved',
            'source' => 'guest',
            'guest_name' => $this->request->input('guest_name', 'Khách mời'),
            'uploader_ip' => $ip,
        ]);

        $limiter->hit('guest_upload', $ip);
        $msg = $needsApproval
            ? 'Ảnh đã được gửi thành công và đang chờ duyệt hiển thị.'
            : 'Cảm ơn bạn đã chia sẻ khoảnh khắc đẹp cùng gia đình.';

        if ($this->request->isAjax()) {
            Response::json([
                'ok' => true,
                'message' => $msg,
                'thumb_url' => ImageService::url($processed['file_key'], 't', $processed['ext']),
            ]);
        }

        $this->app->session()->flash('success', $msg);
        Response::redirect('/gui-anh');
    }

    private function succeed(string $message): never
    {
        if ($this->request->isAjax()) {
            Response::json(['ok' => true, 'message' => $message]);
        }
        $this->app->session()->flash('success', $message);
        Response::redirect('/');
    }

    private function fail(string $error, int $status = 400): never
    {
        if ($this->request->isAjax()) {
            Response::json(['ok' => false, 'error' => $error], $status);
        }
        $this->app->session()->flash('error', $error);
        Response::redirect('/');
    }
}
