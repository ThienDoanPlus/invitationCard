<?php
/** @var string $heading */
/** @var string $subtitle */
/** @var string $actionUrl */
/** @var string $next */
/** @var callable $e */
/** @var callable $csrf */
?>
<main class="auth-shell">
    <div class="auth-card">
        <p class="auth-brand">invitationCard</p>
        <h1><?= $e($heading) ?></h1>
        <p class="auth-sub"><?= $e($subtitle) ?></p>

        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= $e($flash['type']) ?>"><?= $e($flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($actionUrl !== ''): ?>
            <form method="post" action="<?= $e($actionUrl) ?>">
                <?= $csrf() ?>
                <input type="hidden" name="next" value="<?= $e($next) ?>">
                <label class="field">
                    <span>Mật khẩu truy cập</span>
                    <input type="password" name="password" required autofocus placeholder="Nhập mật khẩu">
                </label>
                <button type="submit" class="btn btn-primary btn-block">Tiếp tục</button>
            </form>
        <?php endif; ?>
        <p class="auth-footer"><a href="/admin">Đăng nhập quản trị</a></p>
    </div>
</main>
