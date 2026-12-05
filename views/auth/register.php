<?php
/** @var string $error */
/** @var string $displayName */
/** @var string $username */
/** @var string $weddingSlug */
/** @var string $baseUrl */
/** @var array<string, mixed>|null $loggedInAdmin */
/** @var array<string, string> $supportedLangs */
/** @var \InvitationCard\Services\Localization $lang */
/** @var callable $e */
/** @var callable $csrf */
?>
<canvas id="auth-petals-canvas" class="auth-petals-canvas" aria-hidden="true"></canvas>

<div class="auth-split-shell">
    <?php
    $authMode = 'register';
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
                <a href="/admin/login" class="auth-tab" role="tab" aria-selected="false"><?= $e($lang->t('auth.title')) ?></a>
                <a href="/register" class="auth-tab is-active" role="tab" aria-selected="true"><?= $e($lang->t('auth.register_title')) ?></a>
            </div>

            <div class="auth-card-head">
                <h1><?= $e($lang->t('auth.register_heading')) ?></h1>
                <p><?= $e($lang->t('auth.register_subtitle')) ?></p>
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

            <form method="post" action="/register" class="auth-form" data-register-form>
                <?= $csrf() ?>

                <label class="auth-field">
                    <span class="auth-field-label"><?= $e($lang->t('auth.display_name')) ?></span>
                    <span class="auth-input-wrap">
                        <svg class="auth-input-ic" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M10 16.5 C10 16.5 3.4 12.2 3.4 7.4 C3.4 5 5.2 3.5 7.4 3.5 C8.8 3.5 9.6 4.3 10 5.2 C10.4 4.3 11.2 3.5 12.6 3.5 C14.8 3.5 16.6 5 16.6 7.4 C16.6 12.2 10 16.5 10 16.5 Z"/></svg>
                        <input type="text"
                               name="display_name"
                               required
                               autofocus
                               minlength="2"
                               maxlength="80"
                               value="<?= $e($displayName) ?>"
                               autocomplete="name"
                               placeholder="<?= $e($lang->t('auth.display_name_ph')) ?>">
                    </span>
                </label>

                <label class="auth-field">
                    <span class="auth-field-label"><?= $e($lang->t('auth.username')) ?></span>
                    <span class="auth-input-wrap">
                        <svg class="auth-input-ic" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="10" cy="6.8" r="3.2"/><path d="M4.2 16.5 C4.2 13.3 6.8 11.4 10 11.4 C13.2 11.4 15.8 13.3 15.8 16.5" stroke-linecap="round"/></svg>
                        <input type="text"
                               name="username"
                               required
                               minlength="3"
                               maxlength="32"
                               pattern="[a-zA-Z0-9._-]{3,32}"
                               value="<?= $e($username) ?>"
                               autocomplete="username"
                               placeholder="<?= $e($lang->t('auth.register_username_ph')) ?>">
                    </span>
                    <span class="auth-field-hint"><?= $e($lang->t('auth.username_hint')) ?></span>
                </label>

                <label class="auth-field">
                    <span class="auth-field-label">Đường dẫn thiệp cưới riêng (tùy chọn)</span>
                    <span class="auth-input-wrap">
                        <svg class="auth-input-ic" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M8.5 11.5 L11.5 8.5 M7.2 14.5 L5.5 16.2 A2.8 2.8 0 0 1 1.5 12.2 L4.8 8.9 A2.8 2.8 0 0 1 8.8 8.9 M12.8 5.5 L14.5 3.8 A2.8 2.8 0 0 1 18.5 7.8 L15.2 11.1 A2.8 2.8 0 0 1 11.2 11.1" stroke-linecap="round"/></svg>
                        <input type="text"
                               name="wedding_slug"
                               maxlength="48"
                               pattern="[a-zA-Z0-9-]{3,48}"
                               value="<?= $e($weddingSlug ?? '') ?>"
                               data-slug-input
                               placeholder="Ví dụ: kiet-thuy (để trống sẽ tự tạo từ tên cặp đôi)">
                    </span>
                    <span class="auth-field-hint">Link gửi khách: <strong><?= $e($baseUrl) ?>/w/<span data-slug-preview><?= $e(($weddingSlug ?? '') !== '' ? $weddingSlug : 'ten-cap-doi') ?></span></strong></span>
                </label>

                <label class="auth-field">
                    <span class="auth-field-label"><?= $e($lang->t('auth.password')) ?></span>
                    <span class="auth-input-wrap">
                        <svg class="auth-input-ic" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="4.2" y="9" width="11.6" height="7.8" rx="2"/><path d="M6.8 9 V6.4 A3.2 3.2 0 0 1 13.2 6.4 V9"/></svg>
                        <input type="password"
                               name="password"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               placeholder="<?= $e($lang->t('auth.register_password_ph')) ?>"
                               data-pw-input
                               data-pw-strength-input>
                        <button type="button" class="auth-pw-toggle" data-pw-toggle aria-label="Hiện hoặc ẩn mật khẩu" aria-pressed="false">
                            <svg class="pw-ic-show" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2.2 10 C4.4 6.2 7 4.6 10 4.6 C13 4.6 15.6 6.2 17.8 10 C15.6 13.8 13 15.4 10 15.4 C7 15.4 4.4 13.8 2.2 10 Z"/><circle cx="10" cy="10" r="2.4"/></svg>
                            <svg class="pw-ic-hide" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3 L17 17 M8.2 8.3 A2.4 2.4 0 0 0 11.7 11.8 M4.8 6.4 C3.7 7.4 2.8 8.6 2.2 10 C4.4 13.8 7 15.4 10 15.4 C11.4 15.4 12.7 15 13.9 14.3 M15.6 12.9 C16.5 12 17.2 11.1 17.8 10 C15.6 6.2 13 4.6 10 4.6 C9.1 4.6 8.3 4.7 7.5 5" stroke-linecap="round"/></svg>
                        </button>
                    </span>
                    <div class="auth-strength" data-pw-strength hidden>
                        <div class="auth-strength-bars" aria-hidden="true">
                            <span></span><span></span><span></span><span></span>
                        </div>
                        <small data-pw-strength-label></small>
                    </div>
                </label>

                <label class="auth-field">
                    <span class="auth-field-label"><?= $e($lang->t('auth.confirm_password')) ?></span>
                    <span class="auth-input-wrap">
                        <svg class="auth-input-ic" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4.5 10.5 L8.2 14.2 L15.8 6.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <input type="password"
                               name="confirm_password"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               placeholder="<?= $e($lang->t('auth.confirm_password_ph')) ?>"
                               data-pw-input
                               data-pw-confirm-input>
                        <button type="button" class="auth-pw-toggle" data-pw-toggle aria-label="Hiện hoặc ẩn mật khẩu xác nhận" aria-pressed="false">
                            <svg class="pw-ic-show" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2.2 10 C4.4 6.2 7 4.6 10 4.6 C13 4.6 15.6 6.2 17.8 10 C15.6 13.8 13 15.4 10 15.4 C7 15.4 4.4 13.8 2.2 10 Z"/><circle cx="10" cy="10" r="2.4"/></svg>
                            <svg class="pw-ic-hide" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3 L17 17 M8.2 8.3 A2.4 2.4 0 0 0 11.7 11.8 M4.8 6.4 C3.7 7.4 2.8 8.6 2.2 10 C4.4 13.8 7 15.4 10 15.4 C11.4 15.4 12.7 15 13.9 14.3 M15.6 12.9 C16.5 12 17.2 11.1 17.8 10 C15.6 6.2 13 4.6 10 4.6 C9.1 4.6 8.3 4.7 7.5 5" stroke-linecap="round"/></svg>
                        </button>
                    </span>
                    <span class="auth-match-hint" data-pw-match hidden></span>
                </label>

                <button type="submit" class="btn btn-primary btn-block auth-submit-btn">
                    <span><?= $e($lang->t('auth.register_submit')) ?></span>
                    <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 8 H12.5 M9 4.5 L12.5 8 L9 11.5"/></svg>
                </button>
            </form>

            <div class="auth-card-foot">
                <span><?= $e($lang->t('auth.has_account')) ?></span>
                <a href="/admin/login"><?= $e($lang->t('auth.login_now')) ?></a>
            </div>
        </div>
    </main>
</div>
<script>
(function () {
    const form = document.querySelector('[data-register-form]');
    if (!form) return;
    const nameInput = form.querySelector('input[name="display_name"]');
    const slugInput = form.querySelector('[data-slug-input]');
    const preview = form.querySelector('[data-slug-preview]');
    if (!nameInput || !slugInput || !preview) return;
    let manual = slugInput.value.trim() !== '';
    const toSlug = (v) => v.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 48);
    nameInput.addEventListener('input', () => {
        if (manual) return;
        const s = toSlug(nameInput.value);
        slugInput.value = s;
        preview.textContent = s || 'ten-cap-doi';
    });
    slugInput.addEventListener('input', () => {
        manual = slugInput.value.trim() !== '';
        const s = toSlug(slugInput.value);
        preview.textContent = s || 'ten-cap-doi';
    });
})();
</script>
