<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Services\SiteConfigService;

/**
 * Trình hướng dẫn khởi tạo nhanh trang cưới với 3 trường bắt buộc (FR-01).
 */
final class OnboardingController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $error = '';
        $draft = $siteConfig->draft();

        if ($this->request->isPost()) {
            $this->requireCsrf();
            $result = $siteConfig->runOnboardingWizard(
                $this->request->input('groom_name'),
                $this->request->input('bride_name'),
                $this->request->input('wedding_date')
            );
            if ($result['ok']) {
                $this->app->session()->flash('success', 'Đã khởi tạo bản nháp trang cưới kèm đủ 8 khối nội dung và ngày Âm lịch tự động.');
                Response::redirect('/thiep-cuoi');
            }
            $error = (string) ($result['error'] ?? 'Không thể khởi tạo trang cưới.');
        }

        $this->view('admin/onboarding', [
            'title' => 'Khởi tạo nhanh trang cưới',
            'activeNav' => 'onboarding',
            'error' => $error,
            'draft' => $draft,
            'checklist' => $siteConfig->onboardingChecklist(),
        ], 'admin');
    }
}
