<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\GuestPhotoModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Models\WishModel;
use InvitationCard\Services\ImageService;

/**
 * Kiểm duyệt lời chúc và kho ảnh khách mời chụp tại tiệc (tách biệt với album ảnh cưới chính).
 */
final class ModerationController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $wishModel = new WishModel($this->app->db());
        $photoModel = new PhotoModel($this->app->db());
        $guestPhotoModel = new GuestPhotoModel($this->app->db());

        $this->view('admin/moderation', [
            'title' => 'Kiểm duyệt lời chúc & ảnh khách mời',
            'activeNav' => 'moderation',
            'wishes' => $wishModel->listAll(),
            'pendingPhotos' => $photoModel->pendingList(),
            'guestPhotos' => $guestPhotoModel->listAll(),
        ], 'admin');
    }

    /** @param array<string, string> $params */
    public function wishStatus(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $wishModel = new WishModel($this->app->db());
        $wishModel->setStatus((int) ($params['id'] ?? 0), $this->request->input('status', 'approved'));
        $this->app->session()->flash('success', 'Đã cập nhật trạng thái lời chúc.');
        Response::redirect('/admin/moderation');
    }

    /** @param array<string, string> $params */
    public function deleteWish(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $wishModel = new WishModel($this->app->db());
        $wishModel->delete((int) ($params['id'] ?? 0));
        $this->app->session()->flash('success', 'Đã xóa lời chúc.');
        Response::redirect('/admin/moderation');
    }

    /** @param array<string, string> $params */
    public function photoStatus(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $status = $this->request->input('status', 'approved');
        $photoModel = new PhotoModel($this->app->db());
        $photo = $photoModel->find((int) ($params['id'] ?? 0));
        if ($photo !== null) {
            if ($status === 'delete') {
                ImageService::removePhoto((string) $photo['file_key'], (string) $photo['ext']);
                $photoModel->delete((int) $photo['id']);
            } else {
                $photoModel->setStatus((int) $photo['id'], $status);
            }
        }

        $this->app->session()->flash('success', 'Đã cập nhật trạng thái hình ảnh.');
        Response::redirect('/admin/moderation');
    }

    /** @param array<string, string> $params */
    public function guestPhotoStatus(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $status = $this->request->input('status', 'approved');
        $model = new GuestPhotoModel($this->app->db());
        $photo = $model->find((int) ($params['id'] ?? 0));
        if ($photo !== null) {
            if ($status === 'delete') {
                ImageService::removePhoto((string) $photo['file_key'], (string) $photo['ext'], 'guest_photos');
                $model->delete((int) $photo['id']);
            } else {
                $model->setStatus((int) $photo['id'], $status);
            }
        }

        $this->app->session()->flash('success', 'Đã cập nhật ảnh khách mời.');
        Response::redirect('/admin/moderation');
    }
}
