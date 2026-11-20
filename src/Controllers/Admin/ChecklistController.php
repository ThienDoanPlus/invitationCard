<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\ChecklistModel;

/**
 * Quản lý danh mục công việc chuẩn bị và ngân sách tổ chức lễ cưới.
 */
final class ChecklistController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $model = new ChecklistModel($this->app->db());

        $this->view('admin/checklist', [
            'title' => 'Kế hoạch & Ngân sách cưới',
            'activeNav' => 'checklist',
            'items' => $model->listAll(),
            'summary' => $model->summary(),
        ], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $title = $this->request->input('title');
        if ($title === '') {
            $this->app->session()->flash('error', 'Vui lòng nhập nội dung đầu việc.');
            Response::redirect('/admin/checklist');
        }

        $model = new ChecklistModel($this->app->db());
        $model->create(
            $this->request->input('category', 'Chung'),
            $title,
            $this->request->input('assignee'),
            $this->request->input('due_date'),
            (int) preg_replace('/\D/', '', $this->request->input('budget_planned', '0')),
            (int) preg_replace('/\D/', '', $this->request->input('budget_actual', '0'))
        );

        $this->app->session()->flash('success', 'Đã thêm đầu việc vào kế hoạch.');
        Response::redirect('/admin/checklist');
    }

    /** @param array<string, string> $params */
    public function toggle(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $model = new ChecklistModel($this->app->db());
        $model->toggle((int) ($params['id'] ?? 0));
        Response::redirect('/admin/checklist');
    }

    /** @param array<string, string> $params */
    public function updateBudget(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $actual = (int) preg_replace('/\D/', '', $this->request->input('budget_actual', '0'));
        $model = new ChecklistModel($this->app->db());
        $model->updateActualBudget((int) ($params['id'] ?? 0), $actual);
        $this->app->session()->flash('success', 'Đã cập nhật chi phí thực tế.');
        Response::redirect('/admin/checklist');
    }

    /** @param array<string, string> $params */
    public function delete(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $model = new ChecklistModel($this->app->db());
        $model->delete((int) ($params['id'] ?? 0));
        $this->app->session()->flash('success', 'Đã xóa hạng mục khỏi danh sách.');
        Response::redirect('/admin/checklist');
    }
}
