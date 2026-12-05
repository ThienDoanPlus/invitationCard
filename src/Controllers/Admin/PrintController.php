<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Models\InviteModel;
use InvitationCard\Services\LunarCalendar;

/**
 * Thiết kế và xuất bản in thiệp giấy (A5/A6) cùng thẻ QR đặt tại bàn tiệc.
 */
final class PrintController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $inviteModel = new InviteModel($this->app->db());

        $this->view('admin/print', [
            'title' => 'In thiệp giấy & Thẻ QR bàn tiệc',
            'activeNav' => 'print',
            'events' => $this->settings->events(),
            'weddingLunar' => LunarCalendar::fromSolarString($this->settings->get('wedding_date')),
            'invites' => array_slice($inviteModel->listAll(), 0, 50),
            'guestUploadUrl' => $this->request->baseUrl() . $this->tenantUrl('gui-anh'),
            'homeUrl' => $this->request->baseUrl() . $this->app->publicHomePath(),
        ], 'admin');
    }
}
