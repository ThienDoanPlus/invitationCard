<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\AlbumModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Services\ImageService;

/**
 * Quản lý album ảnh cưới và tải ảnh lên từ khu vực quản trị.
 */
final class AlbumAdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $albumModel = new AlbumModel($this->app->db());
        $photoModel = new PhotoModel($this->app->db());

        $albums = $albumModel->listAll();
        $selectedId = (int) $this->request->query('album', '0');
        if ($selectedId === 0 && $albums !== []) {
            $selectedId = (int) $albums[0]['id'];
        }
        $selectedAlbum = $selectedId > 0 ? $albumModel->find($selectedId) : null;
        $photos = $selectedAlbum ? $photoModel->byAlbum((int) $selectedAlbum['id'], false) : [];

        $this->view('admin/albums', [
            'title' => 'Quản lý album ảnh',
            'activeNav' => 'albums',
            'albums' => $albums,
            'selectedAlbum' => $selectedAlbum,
            'photos' => $photos,
        ], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $title = $this->request->input('title');
        if ($title === '') {
            $this->app->session()->flash('error', 'Vui lòng nhập tên album.');
            Response::redirect('/admin/albums');
        }

        $albumModel = new AlbumModel($this->app->db());
        $id = $albumModel->create(
            $title,
            $this->request->input('description'),
            $this->request->input('visibility', 'public'),
            $this->request->rawInput('password'),
            $this->request->input('allow_guest_upload') === '1'
        );

        $this->app->session()->flash('success', 'Đã tạo album mới.');
        Response::redirect('/admin/albums?album=' . $id);
    }

    /** @param array<string, string> $params */
    public function delete(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $albumId = (int) ($params['id'] ?? 0);
        $photoModel = new PhotoModel($this->app->db());
        foreach ($photoModel->byAlbum($albumId, false) as $photo) {
            ImageService::removePhoto((string) $photo['file_key'], (string) $photo['ext']);
        }

        $albumModel = new AlbumModel($this->app->db());
        $albumModel->delete($albumId);
        $this->app->session()->flash('success', 'Đã xóa album và toàn bộ ảnh liên quan.');
        Response::redirect('/admin/albums');
    }

    public function uploadPhotos(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $albumId = (int) $this->request->input('album_id', '0');
        $albumModel = new AlbumModel($this->app->db());
        if ($albumModel->find($albumId) === null) {
            $this->app->session()->flash('error', 'Album không tồn tại.');
            Response::redirect('/admin/albums');
        }

        $files = $this->request->file('photos');
        if ($files === null || !isset($files['tmp_name'])) {
            $this->app->session()->flash('error', 'Vui lòng chọn ít nhất một tệp ảnh.');
            Response::redirect('/admin/albums?album=' . $albumId);
        }

        $tmpList = is_array($files['tmp_name']) ? $files['tmp_name'] : [$files['tmp_name']];
        $nameList = is_array($files['name']) ? $files['name'] : [$files['name']];
        $errList = is_array($files['error']) ? $files['error'] : [$files['error']];

        $photoModel = new PhotoModel($this->app->db());
        $maxMb = (int) $this->app->config('app.upload_max_mb', 25);
        $uploaded = 0;
        $failed = 0;

        foreach ($tmpList as $idx => $tmpPath) {
            if (($errList[$idx] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $failed++;
                continue;
            }
            $result = ImageService::processUpload((string) $tmpPath, $maxMb);
            if (!$result['ok']) {
                $failed++;
                continue;
            }
            $photoModel->create([
                'album_id' => $albumId,
                'file_key' => $result['file_key'],
                'ext' => $result['ext'],
                'orig_name' => (string) ($nameList[$idx] ?? ''),
                'width' => $result['width'],
                'height' => $result['height'],
                'size_bytes' => $result['size_bytes'],
                'caption' => $this->request->input('caption'),
                'status' => 'approved',
                'source' => 'owner',
                'uploader_ip' => $this->request->ip(),
            ]);
            $uploaded++;
        }

        $msg = 'Đã tải lên thành công ' . $uploaded . ' ảnh' . ($failed > 0 ? ' (' . $failed . ' tệp bỏ qua).' : '.');
        $this->app->session()->flash($uploaded > 0 ? 'success' : 'error', $msg);
        Response::redirect('/admin/albums?album=' . $albumId);
    }

    /** @param array<string, string> $params */
    public function deletePhoto(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $photoModel = new PhotoModel($this->app->db());
        $photo = $photoModel->find((int) ($params['id'] ?? 0));
        $albumId = 0;
        if ($photo !== null) {
            $albumId = (int) $photo['album_id'];
            ImageService::removePhoto((string) $photo['file_key'], (string) $photo['ext']);
            $photoModel->delete((int) $photo['id']);
        }

        $this->app->session()->flash('success', 'Đã xóa ảnh khỏi album.');
        Response::redirect('/admin/albums' . ($albumId > 0 ? '?album=' . $albumId : ''));
    }
}
