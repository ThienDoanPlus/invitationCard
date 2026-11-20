<?php
/** @var string $error */
/** @var string $username */
/** @var string $next */
/** @var callable $e */
/** @var callable $csrf */
?>
<main class="auth-shell">
    <div class="auth-card">
        <p class="auth-brand">invitationCard</p>
        <h1>Đăng nhập quản trị</h1>
        <p class="auth-sub">Nguyễn Thiện Đoan &amp; Nguyễn Thị Tuyết Anh</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error" role="alert"><?= $e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="/admin/login">
            <?= $csrf() ?>
            <input type="hidden" name="next" value="<?= $e($next) ?>">
            <label class="field">
                <span>Tên đăng nhập</span>
                <input type="text" name="username" required autofocus value="<?= $e($username) ?>" autocomplete="username">
            </label>
            <label class="field">
                <span>Mật khẩu</span>
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
        </form>
        <p class="auth-footer"><a href="/">Quay lại trang cưới</a></p>
    </div>
</main>
