<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\InviteModel;
use InvitationCard\Models\TableModel;

/**
 * Quản lý sơ đồ bàn tiệc và sắp xếp chỗ ngồi cho khách mời.
 */
final class TableAdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $tableModel = new TableModel($this->app->db());
        $inviteModel = new InviteModel($this->app->db());

        $tables = $tableModel->listWithStats();
        $invites = $inviteModel->listAll();

        $byTable = [];
        $unassigned = [];
        foreach ($invites as $inv) {
            if ($inv['status'] === 'no') {
                continue;
            }
            $tid = (int) ($inv['table_id'] ?? 0);
            if ($tid > 0) {
                $byTable[$tid][] = $inv;
            } else {
                $unassigned[] = $inv;
            }
        }

        $this->view('admin/tables', [
            'title' => 'Sơ đồ bàn tiệc',
            'activeNav' => 'tables',
            'tables' => $tables,
            'byTable' => $byTable,
            'unassigned' => $unassigned,
        ], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $name = $this->request->input('name');
        if ($name === '') {
            $this->app->session()->flash('error', 'Vui lòng nhập tên bàn tiệc.');
            Response::redirect('/admin/tables');
        }

        $tableModel = new TableModel($this->app->db());
        $tableModel->create(
            $name,
            $this->request->input('area'),
            (int) $this->request->input('capacity', '10'),
            $this->request->input('note')
        );

        $this->app->session()->flash('success', 'Đã thêm bàn tiệc mới.');
        Response::redirect('/admin/tables');
    }

    /** @param array<string, string> $params */
    public function delete(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $tableModel = new TableModel($this->app->db());
        $tableModel->delete((int) ($params['id'] ?? 0));
        $this->app->session()->flash('success', 'Đã xóa bàn tiệc.');
        Response::redirect('/admin/tables');
    }

    public function assign(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $inviteId = (int) $this->request->input('invite_id', '0');
        $tableIdRaw = (int) $this->request->input('table_id', '0');
        $tableId = $tableIdRaw > 0 ? $tableIdRaw : null;

        if ($inviteId > 0) {
            $tableModel = new TableModel($this->app->db());
            $tableModel->assignInvite($inviteId, $tableId);
        }

        if ($this->request->isAjax()) {
            Response::json(['ok' => true]);
        }

        $this->app->session()->flash('success', 'Đã cập nhật chỗ ngồi khách mời.');
        Response::redirect('/admin/tables');
    }
}
