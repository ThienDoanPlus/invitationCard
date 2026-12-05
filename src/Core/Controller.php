<?php

declare(strict_types=1);

namespace InvitationCard\Core;

use InvitationCard\Models\SettingModel;
use InvitationCard\Models\UserModel;
use InvitationCard\Services\Localization;
use InvitationCard\Services\TenantService;

/**
 * Lớp điều khiển cơ sở cung cấp xác thực quản trị, tự động gắn không gian Multi-Tenant, kiểm tra CSRF và nạp dữ liệu dùng chung.
 */
abstract class Controller
{
    protected Request $request;
    protected App $app;
    protected SettingModel $settings;
    protected Localization $lang;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->app = App::get();

        // Tự động gắn không gian SQLite riêng của cặp đôi đang đăng nhập khi truy cập khu vực quản trị hoặc trình sửa trực tiếp /thiep-cuoi
        if ($this->app->activeTenant() === null && $this->shouldBindLoggedInTenant()) {
            $admin = $this->currentAdmin();
            if ($admin !== null) {
                $wedding = TenantService::ensureForUser($this->app, $admin);
                if ($wedding !== null) {
                    $this->app->activateTenant($wedding, false);
                }
            }
        }

        $this->settings = new SettingModel($this->app->db());

        $langCode = $this->request->query('lang');
        if ($langCode !== '' && isset(Localization::SUPPORTED[$langCode])) {
            $this->app->session()->set('lang', $langCode);
            $storedLang = $langCode;
        } else {
            $storedLang = (string) $this->app->session()->get('lang', '');
        }
        if ($storedLang === '') {
            $storedLang = Localization::detectFromHeader(
                (string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''),
                $this->settings->get('default_lang', 'vi')
            );
        }
        $this->lang = new Localization($storedLang);
    }

    private function shouldBindLoggedInTenant(): bool
    {
        $path = $this->request->path();
        if (in_array($path, ['/admin/login', '/admin/register', '/admin/logout', '/login', '/register', '/dang-nhap', '/dang-ky'], true)) {
            return false;
        }
        if ($path === '/admin' || str_starts_with($path, '/admin/')) {
            return true;
        }
        if ($path === '/thiep-cuoi' && $this->request->query('demo') !== '1') {
            return true;
        }

        return false;
    }

    protected function requireCsrf(): void
    {
        if (!Csrf::verify($this->request)) {
            if ($this->request->isAjax()) {
                Response::json(['ok' => false, 'error' => 'Phiên làm việc đã hết hạn, vui lòng tải lại trang.'], 403);
            }
            $this->app->session()->flash('error', 'Yêu cầu không hợp lệ hoặc phiên đã hết hạn. Vui lòng thử lại.');
            Response::redirect($this->request->path());
        }
    }

    /** @return array<string, mixed>|null */
    protected function currentAdmin(): ?array
    {
        $session = $this->app->session();
        $uid = (int) $session->get('admin_user_id', 0);
        if ($uid <= 0) {
            return null;
        }

        $userModel = new UserModel($this->app->masterDb());
        $user = $userModel->find($uid);
        if ($user === null || (int) $user['session_version'] !== (int) $session->get('admin_sv', 0)) {
            $session->forget('admin_user_id');
            $session->forget('admin_sv');
            return null;
        }

        return $user;
    }

    /**
     * Kiểm tra người dùng đang đăng nhập có đúng là chủ sở hữu của không gian cưới đang mở hay không.
     */
    protected function isCurrentTenantOwner(): bool
    {
        $admin = $this->currentAdmin();
        if ($admin === null) {
            return false;
        }

        $tenant = $this->app->activeTenant();
        if ($tenant !== null) {
            return (int) $tenant['user_id'] === (int) $admin['id'];
        }

        return strtolower((string) ($admin['username'] ?? '')) === 'admin';
    }

    protected function tenantSessionKey(string $key): string
    {
        $slug = $this->app->tenantSlug();
        return $slug !== '' ? $key . ':' . $slug : $key;
    }

    protected function tenantUrl(string $subPath = ''): string
    {
        $prefix = $this->app->publicPrefix();
        if ($subPath === '' || $subPath === '/') {
            return $this->app->publicHomePath();
        }

        return $prefix . '/' . ltrim($subPath, '/');
    }

    /** @return array<string, mixed> */
    protected function requireAdmin(): array
    {
        $user = $this->currentAdmin();
        if ($user !== null) {
            return $user;
        }

        if ($this->request->isAjax()) {
            Response::json(['ok' => false, 'error' => 'Vui lòng đăng nhập quản trị để tiếp tục.'], 401);
        }

        Response::redirect('/admin/login?next=' . rawurlencode($this->request->path()));
    }

    /** @param array<string, mixed> $data */
    protected function view(string $template, array $data = [], ?string $layout = 'public', int $status = 200): never
    {
        $baseUrl = $this->request->baseUrl();
        $tenantPrefix = $this->app->publicPrefix();
        $publicHomePath = $this->app->publicHomePath();

        $shared = [
            'appConfig' => $this->app->config('app'),
            'settings' => $this->settings->all(),
            'flash' => $this->app->session()->pullFlash(),
            'adminUser' => $this->currentAdmin(),
            'activeTenant' => $this->app->activeTenant(),
            'tenantPrefix' => $tenantPrefix,
            'publicHomePath' => $publicHomePath,
            'publicWeddingUrl' => $baseUrl . $publicHomePath,
            'isTenantOwner' => $this->isCurrentTenantOwner(),
            'lang' => $this->lang,
            'supportedLangs' => Localization::SUPPORTED,
            'currentPath' => $this->request->path(),
            'baseUrl' => $baseUrl,
        ];

        Response::html(View::render($template, array_merge($shared, $data), $layout), $status);
    }
}
