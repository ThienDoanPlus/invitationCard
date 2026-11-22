<?php
/** @var string $error */
/** @var string $username */
/** @var string $next */
/** @var array<string, mixed>|null $loggedInAdmin */
/** @var array<string, string> $supportedLangs */
/** @var \InvitationCard\Services\Localization $lang */
/** @var callable $e */
/** @var callable $csrf */
?>
<canvas id="auth-petals-canvas" class="auth-petals-canvas" aria-hidden="true"></canvas>

<div class="auth-split-shell">
    <?php
    $authMode = 'login';
    require __DIR__ . '/_studio_panel.php';
    ?>

    <main class="auth-form-stage">
        <div class="auth-topbar">
            <a href="/" class="auth-back-link">
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3.5 L5.5 8 L10 12.5"/></svg>
                <span><?= $e($lang->t('auth.back_home')) ?></span>
            </a>

            <div class="auth-topbar-right">
                <a href="/thiep-cuoi" class="auth-sample-link"><?= $e($lang->t('home.sample_btn')) ?></a>
                <select class="lang-select" data-dropdown data-lang-select aria-label="Language">
                    <?php foreach ($supportedLangs as $lCode => $lLabel): ?>
                        <option value="<?= $e($lCode) ?>" <?= $lang->code() === $lCode ? 'selected' : '' ?>><?= $e($lLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="auth-card-atelier">
            <div class="auth-mode-tabs" role="tablist" aria-label="Chuyển đổi đăng nhập và đăng ký">
                <a href="/admin/login" class="auth-tab is-active" role="tab" aria-selected="true"><?= $e($lang->t('auth.title')) ?></a>
                <a href="/register" class="auth-tab" role="tab" aria-selected="false"><?= $e($lang->t('auth.register_title')) ?></a>
            </div>

            <div class="auth-card-head">
                <h1><?= $e($lang->t('auth.welcome_back')) ?></h1>
                <p><?= $e($lang->t('auth.subtitle')) ?></p>
            </div>

            <?php if (!empty($loggedInAdmin)): ?>
                <div class="auth-notice auth-notice--ok" role="status">
                    <div>
                        <span class="auth-notice-label"><?= $e($lang->t('auth.signed_in_as')) ?></span>
                        <strong><?= $e((string) ($loggedInAdmin['display_name'] ?? $loggedInAdmin['username'] ?? 'Admin')) ?></strong>
                    </div>
                    <a href="/admin" class="btn btn-outline btn-xs"><?= $e($lang->t('auth.go_admin')) ?></a>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="auth-notice auth-notice--err" role="alert"><?= $e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="/admin/login" class="auth-form" novalidate>
                <?= $csrf() ?>
                <input type="hidden" name="next" value="<?= $e($next) ?>">

                <label class="auth-field">
                    <span class="auth-field-label"><?= $e($lang->t('auth.username')) ?></span>
                    <span class="auth-input-wrap">
                        <svg class="auth-input-ic" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="10" cy="6.8" r="3.2"/><path d="M4.2 16.5 C4.2 13.3 6.8 11.4 10 11.4 C13.2 11.4 15.8 13.3 15.8 16.5" stroke-linecap="round"/></svg>
                        <input type="text"
                               name="username"
                               required
                               autofocus
                               value="<?= $e($username) ?>"
                               autocomplete="username"
                               placeholder="<?= $e($lang->t('auth.username_ph')) ?>">
                    </span>
                </label>

                <label class="auth-field">
                    <span class="auth-field-label"><?= $e($lang->t('auth.password')) ?></span>
                    <span class="auth-input-wrap">
                        <svg class="auth-input-ic" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="4.2" y="9" width="11.6" height="7.8" rx="2"/><path d="M6.8 9 V6.4 A3.2 3.2 0 0 1 13.2 6.4 V9"/></svg>
                        <input type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="<?= $e($lang->t('auth.password_ph')) ?>"
                               data-pw-input>
                        <button type="button" class="auth-pw-toggle" data-pw-toggle aria-label="Hiện hoặc ẩn mật khẩu" aria-pressed="false">
                            <svg class="pw-ic-show" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2.2 10 C4.4 6.2 7 4.6 10 4.6 C13 4.6 15.6 6.2 17.8 10 C15.6 13.8 13 15.4 10 15.4 C7 15.4 4.4 13.8 2.2 10 Z"/><circle cx="10" cy="10" r="2.4"/></svg>
                            <svg class="pw-ic-hide" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3 L17 17 M8.2 8.3 A2.4 2.4 0 0 0 11.7 11.8 M4.8 6.4 C3.7 7.4 2.8 8.6 2.2 10 C4.4 13.8 7 15.4 10 15.4 C11.4 15.4 12.7 15 13.9 14.3 M15.6 12.9 C16.5 12 17.2 11.1 17.8 10 C15.6 6.2 13 4.6 10 4.6 C9.1 4.6 8.3 4.7 7.5 5" stroke-linecap="round"/></svg>
                        </button>
                    </span>
                </label>

                <button type="submit" class="btn btn-primary btn-block auth-submit-btn">
                    <span><?= $e($lang->t('auth.submit')) ?></span>
                    <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 8 H12.5 M9 4.5 L12.5 8 L9 11.5"/></svg>
                </button>
            </form>

            <div class="auth-card-foot">
                <span><?= $e($lang->t('auth.no_account')) ?></span>
                <a href="/register"><?= $e($lang->t('auth.create_now')) ?></a>
            </div>
        </div>
    </main>
</div>
