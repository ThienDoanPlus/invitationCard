<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Models\AlbumModel;
use InvitationCard\Models\ChecklistModel;
use InvitationCard\Models\GuestPhotoModel;
use InvitationCard\Models\InviteModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Models\TableModel;
use InvitationCard\Models\WishModel;
use InvitationCard\Services\SiteConfigService;

/**
 * Trang tổng quan phân tích khách mời, bàn tiệc, kiểm duyệt và tiến độ tổ chức cưới.
 */
final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $db = $this->app->db();

        $inviteModel = new InviteModel($db);
        $tableModel = new TableModel($db);
        $photoModel = new PhotoModel($db);
        $guestPhotoModel = new GuestPhotoModel($db);
        $wishModel = new WishModel($db);
        $checklistModel = new ChecklistModel($db);
        $albumModel = new AlbumModel($db);
        $siteConfig = new SiteConfigService($db, $this->settings);

        $tables = $tableModel->listWithStats();
        $totalSeats = 0;
        $seated = 0;
        foreach ($tables as $t) {
            $totalSeats += (int) $t['capacity'];
            $seated += (int) $t['seated_guests'];
        }

        $this->view('admin/dashboard', [
            'title' => 'Tổng quan quản trị',
            'activeNav' => 'dashboard',
            'stats' => $inviteModel->summary(),
            'tablesCount' => count($tables),
            'totalSeats' => $totalSeats,
            'seatedGuests' => $seated,
            'pendingPhotos' => $photoModel->countPending() + $guestPhotoModel->countPending(),
            'pendingWishes' => $wishModel->countPending(),
            'checklistSummary' => $checklistModel->summary(),
            'onboardingChecklist' => $siteConfig->onboardingChecklist(),
            'hasUnpublishedChanges' => $siteConfig->hasUnpublishedChanges(),
            'albumsCount' => count($albumModel->listAll()),
            'recentInvites' => array_slice($inviteModel->listAll(), 0, 8),
            'themes' => $this->app->config('themes', []),
            'cardStyles' => $this->app->config('card_styles', []),
            'draft' => $siteConfig->draft(),
        ], 'admin');
    }
}
