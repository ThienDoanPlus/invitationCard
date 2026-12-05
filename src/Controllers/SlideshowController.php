<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\GuestPhotoModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Models\WishModel;
use InvitationCard\Services\ImageService;
use InvitationCard\Services\SiteConfigService;

/**
 * Màn hình trình chiếu trực tiếp tại sảnh tiệc cưới, tự động cập nhật ảnh cưới, ảnh khách mời và lời chúc mới.
 */
final class SlideshowController extends Controller
{
    public function index(): void
    {
        if ($this->settings->get('slideshow_enabled', '1') !== '1' && !$this->isCurrentTenantOwner()) {
            Response::notFound();
        }

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $published = $siteConfig->published();
        $couple = (string) ($published['groom_name'] ?? '') . ' & ' . (string) ($published['bride_name'] ?? '');

        $this->view('public/slideshow', [
            'title' => 'Trình chiếu tiệc cưới - ' . $couple,
            'uploadUrl' => $this->request->baseUrl() . $this->tenantUrl('gui-anh'),
            'feedUrl' => $this->tenantUrl('api/slideshow'),
            'exitUrl' => $this->app->publicHomePath(),
        ], 'bare');
    }

    public function feed(): void
    {
        $photoModel = new PhotoModel($this->app->db());
        $guestPhotoModel = new GuestPhotoModel($this->app->db());
        $wishModel = new WishModel($this->app->db());
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $published = $siteConfig->published();

        $guestPhotos = array_map(static fn (array $p): array => [
            'id' => 'g-' . (int) $p['id'],
            'url' => ImageService::url((string) $p['file_key'], 'm', (string) $p['ext'], 'guest_photos'),
            'caption' => (string) $p['caption'],
            'guest_name' => (string) $p['guest_name'],
            'source' => 'guest',
        ], $guestPhotoModel->approved(30));

        $albumPhotos = array_map(static fn (array $p): array => [
            'id' => 'a-' . (int) $p['id'],
            'url' => ImageService::url((string) $p['file_key'], 'm', (string) $p['ext'], 'photos'),
            'caption' => (string) $p['caption'],
            'guest_name' => (string) $p['guest_name'],
            'source' => (string) $p['source'],
        ], $photoModel->recentApproved(30));

        $wishes = array_map(static fn (array $w): array => [
            'id' => (int) $w['id'],
            'name' => (string) $w['name'],
            'relation' => (string) $w['relation'],
            'message' => (string) $w['message'],
        ], $wishModel->approved(30));

        Response::json([
            'ok' => true,
            'couple' => (string) ($published['groom_name'] ?? '') . ' & ' . (string) ($published['bride_name'] ?? ''),
            'date' => (string) ($published['wedding_date'] ?? ''),
            'photos' => array_merge($guestPhotos, $albumPhotos),
            'wishes' => $wishes,
        ]);
    }
}
