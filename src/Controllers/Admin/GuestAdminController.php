<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\InviteModel;
use InvitationCard\Models\TableModel;
use InvitationCard\Services\XlsxExporter;

/**
 * Quản lý danh sách khách mời, nhập hàng loạt và xuất báo cáo CSV tương thích Excel.
 */
final class GuestAdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $inviteModel = new InviteModel($this->app->db());
        $tableModel = new TableModel($this->app->db());

        $filters = [
            'q' => $this->request->query('q'),
            'side' => $this->request->query('side'),
            'status' => $this->request->query('status'),
        ];

        $this->view('admin/guests', [
            'title' => 'Quản lý khách mời',
            'activeNav' => 'guests',
            'invites' => $inviteModel->listAll($filters),
            'filters' => $filters,
            'stats' => $inviteModel->summary(),
            'roles' => $this->app->config('roles', []),
            'cardStyles' => $this->app->config('card_styles', []),
            'tables' => $tableModel->listWithStats(),
        ], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $name = $this->request->input('name');
        if ($name === '') {
            $this->app->session()->flash('error', 'Vui lòng nhập tên khách mời.');
            Response::redirect('/admin/guests');
        }

        $inviteModel = new InviteModel($this->app->db());
        $inviteModel->create([
            'role_key' => $this->request->input('role_key', 'ban'),
            'salutation' => $this->request->input('salutation'),
            'name' => $name,
            'slug' => $this->request->input('slug'),
            'phone' => $this->request->input('phone'),
            'side' => $this->request->input('side', 'groom'),
            'guests' => (int) $this->request->input('guests', '1'),
            'max_guests' => (int) $this->request->input('max_guests', '6'),
            'table_id' => (int) $this->request->input('table_id', '0'),
            'custom_message' => $this->request->input('custom_message'),
            'note' => $this->request->input('note'),
        ]);

        $this->app->session()->flash('success', 'Đã thêm khách mời và tạo đường dẫn thiệp riêng.');
        Response::redirect('/admin/guests');
    }

    /** @param array<string, string> $params */
    public function update(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $id = (int) ($params['id'] ?? 0);
        $inviteModel = new InviteModel($this->app->db());
        $inviteModel->update($id, [
            'role_key' => $this->request->input('role_key'),
            'salutation' => $this->request->input('salutation'),
            'name' => $this->request->input('name'),
            'slug' => $this->request->input('slug'),
            'phone' => $this->request->input('phone'),
            'side' => $this->request->input('side'),
            'status' => $this->request->input('status'),
            'guests' => (int) $this->request->input('guests', '1'),
            'table_id' => (int) $this->request->input('table_id', '0'),
            'note' => $this->request->input('note'),
        ]);

        $this->app->session()->flash('success', 'Đã cập nhật thông tin khách mời.');
        Response::redirect('/admin/guests');
    }

    /** @param array<string, string> $params */
    public function delete(array $params): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $inviteModel = new InviteModel($this->app->db());
        $inviteModel->delete((int) ($params['id'] ?? 0));
        $this->app->session()->flash('success', 'Đã xóa khách mời khỏi danh sách.');
        Response::redirect('/admin/guests');
    }

    public function bulkImport(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $raw = $this->request->rawInput('bulk_lines');
        $defaultSide = $this->request->input('default_side', 'groom');
        $defaultRole = $this->request->input('default_role', 'ban');
        $lines = preg_split('/\R/', $raw) ?: [];

        $inviteModel = new InviteModel($this->app->db());
        $created = 0;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            $name = $parts[0] ?? '';
            if ($name === '') {
                continue;
            }
            $salutation = $parts[1] ?? '';
            $phone = $parts[2] ?? '';
            $inviteModel->create([
                'name' => $name,
                'role_key' => $defaultRole,
                'salutation' => $salutation,
                'phone' => $phone,
                'side' => $defaultSide,
            ]);
            $created++;
        }

        $this->app->session()->flash('success', 'Đã nhập thành công ' . $created . ' khách mời.');
        Response::redirect('/admin/guests');
    }

    public function exportCsv(): void
    {
        $this->requireAdmin();
        $inviteModel = new InviteModel($this->app->db());
        $rows = $inviteModel->listAll();

        $fp = fopen('php://temp', 'r+');
        if ($fp === false) {
            Response::notFound();
        }
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, [
            'Xưng hô', 'Họ tên', 'Số điện thoại', 'Phía gia đình', 'Trạng thái',
            'Số người', 'Buổi lễ', 'Thực đơn', 'Bàn tiệc', 'Đường dẫn thiệp', 'Đã mở thiệp', 'Ghi chú',
        ]);

        $baseUrl = $this->request->baseUrl();
        foreach ($rows as $row) {
            $sideText = $row['side'] === 'bride' ? 'Nhà gái' : 'Nhà trai';
            $statusText = match ($row['status']) {
                'yes' => 'Tham dự',
                'no' => 'Từ chối',
                default => 'Chưa phản hồi',
            };
            $dietText = match ($row['dietary']) {
                'vegetarian' => 'Ăn chay',
                'allergy' => 'Dị ứng: ' . (string) $row['dietary_note'],
                default => 'Tiêu chuẩn',
            };
            $prefix = $this->app->publicPrefix();
            $link = !empty($row['slug'])
                ? $baseUrl . ($prefix !== '' ? $prefix . '/' . (string) $row['slug'] : '/moi/' . (string) $row['slug'])
                : '';

            fputcsv($fp, [
                (string) $row['salutation'],
                (string) $row['name'],
                (string) $row['phone'],
                $sideText,
                $statusText,
                (string) $row['guests'],
                (string) $row['event_choice'],
                $dietText,
                (string) ($row['table_name'] ?? ''),
                $link,
                (string) ($row['opened_at'] ?? ''),
                trim((string) $row['note'] . ' ' . (string) $row['rsvp_message']),
            ]);
        }

        rewind($fp);
        $csv = (string) stream_get_contents($fp);
        fclose($fp);

        Response::downloadContent($csv, 'danh-sach-khach-moi-' . date('Ymd') . '.csv', 'text/csv; charset=utf-8');
    }

    public function exportXlsx(): void
    {
        $this->requireAdmin();
        $inviteModel = new InviteModel($this->app->db());
        $rows = $inviteModel->listAll();

        $headers = [
            'Xưng hô', 'Họ tên', 'Số điện thoại', 'Phía gia đình', 'Trạng thái',
            'Số người', 'Giới hạn đi cùng', 'Buổi lễ', 'Thực đơn', 'Bàn tiệc', 'Đường dẫn thiệp', 'Lời chúc / Ghi chú',
        ];
        $baseUrl = $this->request->baseUrl();
        $dataRows = [];

        foreach ($rows as $row) {
            $sideText = $row['side'] === 'bride' ? 'Nhà gái' : 'Nhà trai';
            $statusText = match ($row['status']) {
                'yes' => 'Tham dự',
                'no' => 'Từ chối',
                default => 'Chưa phản hồi',
            };
            $dietText = match ($row['dietary']) {
                'vegetarian' => 'Ăn chay',
                'allergy' => 'Dị ứng: ' . (string) $row['dietary_note'],
                default => 'Tiêu chuẩn',
            };
            $prefix = $this->app->publicPrefix();
            $link = !empty($row['slug'])
                ? $baseUrl . ($prefix !== '' ? $prefix . '/' . (string) $row['slug'] : '/moi/' . (string) $row['slug'])
                : '';

            $dataRows[] = [
                (string) $row['salutation'],
                (string) $row['name'],
                (string) $row['phone'],
                $sideText,
                $statusText,
                (int) $row['guests'],
                (int) $row['max_guests'],
                (string) $row['event_choice'],
                $dietText,
                (string) ($row['table_name'] ?? ''),
                $link,
                trim((string) $row['note'] . ' ' . (string) $row['rsvp_message']),
            ];
        }

        $xlsx = XlsxExporter::build($headers, $dataRows, 'KhachMoi');
        Response::downloadContent(
            $xlsx,
            'danh-sach-khach-moi-' . date('Ymd') . '.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );
    }
}
