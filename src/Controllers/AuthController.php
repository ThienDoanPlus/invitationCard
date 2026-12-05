<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\UserModel;
use InvitationCard\Services\RateLimiter;
use InvitationCard\Services\SanitizerService;
use InvitationCard\Services\TenantService;

/**
 * Xử lý đăng nhập, đăng ký tài khoản cặp đôi (tự khởi tạo không gian Multi-Tenant) và đăng xuất khu vực quản trị.
 */
final class AuthController extends Controller
{
    public function login(): void
    {
        $loggedInAdmin = $this->currentAdmin();
        $error = '';
        $username = '';
        $next = $this->safeNext($this->request->query('next', '/admin'));

        if ($this->request->isPost()) {
            $this->requireCsrf();
            $username = $this->request->input('username');
            $password = $this->request->rawInput('password');
            $next = $this->safeNext($this->request->input('next', '/admin'));

            $masterDb = $this->app->masterDb();
            $limiter = new RateLimiter($masterDb);
            $ip = $this->request->ip();

            if (!$limiter->allowed('login', $ip)) {
                $error = $this->lang->t('auth.too_many');
            } else {
                $userModel = new UserModel($masterDb);
                $user = $userModel->verify($username, $password);
                if ($user !== null) {
                    $limiter->clear('login', $ip);
                    TenantService::ensureForUser($this->app, $user);
                    $session = $this->app->session();
                    $session->regenerate();
                    $session->set('admin_user_id', (int) $user['id']);
                    $session->set('admin_sv', (int) $user['session_version']);
                    Response::redirect($next);
                }
                $limiter->hit('login', $ip);
                $error = $this->lang->t('auth.invalid');
            }
        }

        $this->view('auth/login', [
            'title' => $this->lang->t('auth.title'),
            'error' => $error,
            'username' => $username,
            'next' => $next,
            'loggedInAdmin' => $loggedInAdmin,
            'authMode' => 'login',
        ], 'bare');
    }

    public function register(): void
    {
        $loggedInAdmin = $this->currentAdmin();
        $error = '';
        $displayName = '';
        $username = '';
        $weddingSlug = '';

        if ($this->request->isPost()) {
            $this->requireCsrf();
            $displayName = SanitizerService::cleanText($this->request->rawInput('display_name'), 80);
            $username = trim($this->request->input('username'));
            $rawWeddingSlug = trim($this->request->input('wedding_slug'));
            $weddingSlug = $rawWeddingSlug !== '' ? TenantService::slugify($rawWeddingSlug) : '';
            $password = $this->request->rawInput('password');
            $confirm = $this->request->rawInput('confirm_password');

            $masterDb = $this->app->masterDb();
            $limiter = new RateLimiter($masterDb);
            $ip = $this->request->ip();

            if (!$limiter->allowed('register', $ip)) {
                $error = $this->lang->t('auth.too_many');
            } elseif (mb_strlen($displayName) < 2) {
                $error = $this->lang->t('auth.err_display_name');
            } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,32}$/', $username)) {
                $error = $this->lang->t('auth.err_username_fmt');
            } elseif ($rawWeddingSlug !== '' && ($slugErr = TenantService::validateSlug($weddingSlug)) !== null) {
                $error = $slugErr;
            } elseif ($weddingSlug !== '' && TenantService::findBySlug($masterDb, $weddingSlug) !== null) {
                $error = 'Đường dẫn thiệp "/w/' . $weddingSlug . '" đã có cặp đôi khác sử dụng. Vui lòng chọn đường dẫn khác.';
            } elseif (mb_strlen($password) < 8) {
                $error = $this->lang->t('auth.err_password_len');
            } elseif ($password !== $confirm) {
                $error = $this->lang->t('auth.err_password_match');
            } else {
                $userModel = new UserModel($masterDb);
                if ($userModel->findByUsername($username) !== null) {
                    $limiter->hit('register', $ip);
                    $error = $this->lang->t('auth.err_username_taken');
                } else {
                    $user = $userModel->create($username, $password, $displayName);
                    $wedding = TenantService::createForUser(
                        $this->app,
                        (int) $user['id'],
                        $weddingSlug !== '' ? $weddingSlug : $displayName,
                        $displayName
                    );
                    $limiter->clear('register', $ip);
                    $session = $this->app->session();
                    $session->regenerate();
                    $session->set('admin_user_id', (int) $user['id']);
                    $session->set('admin_sv', (int) $user['session_version']);
                    $session->flash(
                        'success',
                        $this->lang->t('auth.register_welcome', ['name' => $displayName])
                        . ' Đường dẫn thiệp riêng của bạn: ' . $this->request->baseUrl() . '/w/' . (string) $wedding['slug']
                    );
                    Response::redirect('/admin/onboarding');
                }
            }
        }

        $this->view('auth/register', [
            'title' => $this->lang->t('auth.register_title'),
            'error' => $error,
            'displayName' => $displayName,
            'username' => $username,
            'weddingSlug' => $weddingSlug,
            'loggedInAdmin' => $loggedInAdmin,
            'authMode' => 'register',
        ], 'bare');
    }

    public function logout(): void
    {
        $this->requireCsrf();
        $session = $this->app->session();
        $session->forget('admin_user_id');
        $session->forget('admin_sv');
        $session->regenerate();
        Response::redirect('/');
    }

    private function safeNext(string $next): string
    {
        return preg_match('#^/admin(/[a-zA-Z0-9/_-]*)?$#', $next) === 1 ? $next : '/admin';
    }
}
