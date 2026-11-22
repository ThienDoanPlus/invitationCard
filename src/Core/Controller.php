<?php

declare(strict_types=1);

namespace InvitationCard\Core;

use InvitationCard\Models\SettingModel;
use InvitationCard\Models\UserModel;
use InvitationCard\Services\Localization;

/**
 * Lớp điều khiển cơ sở cung cấp xác thực quản trị, kiểm tra CSRF và nạp dữ liệu dùng chung.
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

        $userModel = new UserModel($this->app->db());
        $user = $userModel->find($uid);
        if ($user === null || (int) $user['session_version'] !== (int) $session->get('admin_sv', 0)) {
            $session->forget('admin_user_id');
            $session->forget('admin_sv');
            return null;
        }

        return $user;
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
        $shared = [
            'appConfig' => $this->app->config('app'),
            'settings' => $this->settings->all(),
            'flash' => $this->app->session()->pullFlash(),
            'adminUser' => $this->currentAdmin(),
            'lang' => $this->lang,
            'supportedLangs' => Localization::SUPPORTED,
            'currentPath' => $this->request->path(),
            'baseUrl' => $this->request->baseUrl(),
        ];

        Response::html(View::render($template, array_merge($shared, $data), $layout), $status);
    }
}
