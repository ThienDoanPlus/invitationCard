<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Models\WishModel;
use InvitationCard\Services\ImageService;

/**
 * Màn hình trình chiếu trực tiếp tại sảnh tiệc cưới, tự động cập nhật ảnh và lời chúc mới.
 */
final class SlideshowController extends Controller
{
    public function index(): void
    {
        if ($this->settings->get('slideshow_enabled', '1') !== '1' && $this->currentAdmin() === null) {
            Response::notFound();
        }

        $this->view('public/slideshow', [
            'title' => 'Trình chiếu tiệc cưới - ' . $this->settings->get('groom_name') . ' & ' . $this->settings->get('bride_name'),
            'uploadUrl' => $this->request->baseUrl() . '/gui-anh',
        ], 'bare');
    }

    public function feed(): void
    {
        $photoModel = new PhotoModel($this->app->db());
        $wishModel = new WishModel($this->app->db());

        $photos = array_map(static fn (array $p): array => [
            'id' => (int) $p['id'],
            'url' => ImageService::url((string) $p['file_key'], 'm', (string) $p['ext']),
            'caption' => (string) $p['caption'],
            'guest_name' => (string) $p['guest_name'],
            'source' => (string) $p['source'],
        ], $photoModel->recentApproved(40));

        $wishes = array_map(static fn (array $w): array => [
            'id' => (int) $w['id'],
            'name' => (string) $w['name'],
            'relation' => (string) $w['relation'],
            'message' => (string) $w['message'],
        ], $wishModel->approved(30));

        Response::json([
            'ok' => true,
            'couple' => $this->settings->get('groom_name') . ' & ' . $this->settings->get('bride_name'),
            'date' => $this->settings->get('wedding_date'),
            'photos' => $photos,
            'wishes' => $wishes,
        ]);
    }
}
