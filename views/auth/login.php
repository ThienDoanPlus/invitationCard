<?php
/** @var string $error */
/** @var string $username */
/** @var string $next */
/** @var array<string, mixed>|null $loggedInAdmin */
/** @var \InvitationCard\Services\Localization $lang */
/** @var callable $e */
/** @var callable $csrf */
?>
<main class="auth-shell">
    <div class="auth-card">
        <p class="auth-brand">invitationCard</p>
        <h1><?= $e($lang->t('auth.title')) ?></h1>
        <p class="auth-sub"><?= $e($lang->t('auth.subtitle')) ?></p>

        <?php if (!empty($loggedInAdmin)): ?>
            <div class="alert alert-success" role="status">
                <span><?= $e($lang->t('auth.signed_in_as')) ?> <strong><?= $e((string) ($loggedInAdmin['display_name'] ?? $loggedInAdmin['username'] ?? 'Admin')) ?></strong></span>
                <a href="/admin" class="btn btn-outline btn-xs"><?= $e($lang->t('auth.go_admin')) ?></a>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error" role="alert"><?= $e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="/admin/login">
            <?= $csrf() ?>
            <input type="hidden" name="next" value="<?= $e($next) ?>">
            <label class="field">
                <span><?= $e($lang->t('auth.username')) ?></span>
                <input type="text" name="username" required autofocus value="<?= $e($username) ?>" autocomplete="username">
            </label>
            <label class="field">
                <span><?= $e($lang->t('auth.password')) ?></span>
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <button type="submit" class="btn btn-primary btn-block"><?= $e($lang->t('auth.submit')) ?></button>
        </form>
        <p class="auth-footer"><a href="/"><?= $e($lang->t('auth.back_home')) ?></a></p>
    </div>
</main>
