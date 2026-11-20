<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\UserModel;
use InvitationCard\Services\RateLimiter;

/**
 * Xử lý đăng nhập và đăng xuất khu vực quản trị.
 */
final class AuthController extends Controller
{
    public function login(): void
    {
        if ($this->currentAdmin() !== null) {
            Response::redirect('/admin');
        }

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
                $error = 'Bạn đã đăng nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.';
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
                $error = 'Tên đăng nhập hoặc mật khẩu chưa chính xác.';
            }
        }

        $this->view('auth/login', [
            'title' => 'Đăng nhập quản trị',
            'error' => $error,
            'username' => $username,
            'next' => $next,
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
