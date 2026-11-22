<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\UserModel;
use InvitationCard\Services\RateLimiter;
use InvitationCard\Services\SanitizerService;

/**
 * Xử lý đăng nhập, đăng ký tài khoản và đăng xuất khu vực quản trị.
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

            $limiter = new RateLimiter($this->app->db());
            $ip = $this->request->ip();

            if (!$limiter->allowed('login', $ip)) {
                $error = $this->lang->t('auth.too_many');
            } else {
                $userModel = new UserModel($this->app->db());
                $user = $userModel->verify($username, $password);
                if ($user !== null) {
                    $limiter->clear('login', $ip);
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

        if ($this->request->isPost()) {
            $this->requireCsrf();
            $displayName = SanitizerService::cleanText($this->request->rawInput('display_name'), 80);
            $username = trim($this->request->input('username'));
            $password = $this->request->rawInput('password');
            $confirm = $this->request->rawInput('confirm_password');

            $limiter = new RateLimiter($this->app->db());
            $ip = $this->request->ip();

            if (!$limiter->allowed('register', $ip)) {
                $error = $this->lang->t('auth.too_many');
            } elseif (mb_strlen($displayName) < 2) {
                $error = $this->lang->t('auth.err_display_name');
            } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,32}$/', $username)) {
                $error = $this->lang->t('auth.err_username_fmt');
            } elseif (mb_strlen($password) < 8) {
                $error = $this->lang->t('auth.err_password_len');
            } elseif ($password !== $confirm) {
                $error = $this->lang->t('auth.err_password_match');
            } else {
                $userModel = new UserModel($this->app->db());
                if ($userModel->findByUsername($username) !== null) {
                    $limiter->hit('register', $ip);
                    $error = $this->lang->t('auth.err_username_taken');
                } else {
                    $user = $userModel->create($username, $password, $displayName);
                    $limiter->clear('register', $ip);
                    $session = $this->app->session();
                    $session->regenerate();
                    $session->set('admin_user_id', (int) $user['id']);
                    $session->set('admin_sv', (int) $user['session_version']);
                    $session->flash('success', $this->lang->t('auth.register_welcome', ['name' => $displayName]));
                    Response::redirect('/admin/onboarding');
                }
            }
        }

        $this->view('auth/register', [
            'title' => $this->lang->t('auth.register_title'),
            'error' => $error,
            'displayName' => $displayName,
            'username' => $username,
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
