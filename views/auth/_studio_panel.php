<?php
/**
 * Cột trưng bày Studio thiết kế thiệp cưới sống động dùng chung cho Đăng nhập và Đăng ký.
 *
 * @var string $authMode
 * @var \InvitationCard\Services\Localization $lang
 * @var callable $e
 */
$isRegister = ($authMode ?? 'login') === 'register';
?>
<aside class="auth-studio-panel" aria-label="Không gian thiết kế thiệp cưới invitationCard">
    <div class="auth-studio-bg" aria-hidden="true">
        <span class="auth-bloom auth-bloom-1"></span>
        <span class="auth-bloom auth-bloom-2"></span>
        <span class="auth-bloom auth-bloom-3"></span>
    </div>

    <div class="auth-studio-inner">
        <a href="/" class="auth-studio-brand">
            <span class="auth-brand-crest">IC</span>
            <span class="auth-brand-stack">
                <strong>invitationCard</strong>
                <small>Wedding Invitation Studio</small>
            </span>
        </a>

        <div class="auth-studio-hero">
            <p class="auth-studio-eyebrow">
                <?= $e($isRegister ? $lang->t('auth.studio_eyebrow_register') : $lang->t('auth.studio_eyebrow_login')) ?>
            </p>
            <h2 class="auth-studio-headline">
                <?= $e($isRegister ? $lang->t('auth.studio_headline_register') : $lang->t('auth.studio_headline_login')) ?>
            </h2>
            <p class="auth-studio-copy">
                <?= $e($lang->t('auth.studio_copy')) ?>
            </p>
        </div>

        <div class="auth-atelier-stage" aria-hidden="true">
            <svg class="atelier-botanical atelier-botanical-tl" viewBox="0 0 120 140" fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round">
                <path d="M18 130 C32 88, 56 54, 96 18"/>
                <path d="M40 94 C22 86, 14 72, 16 58 C32 62, 42 76, 40 94 Z"/>
                <path d="M62 64 C78 60, 92 50, 100 36 C82 36, 68 46, 62 64 Z"/>
                <path d="M52 76 C40 60, 40 42, 48 28 C60 40, 62 58, 52 76 Z"/>
                <circle cx="102" cy="14" r="3" fill="currentColor" opacity="0.45"/>
            </svg>

            <div class="atelier-card-back"></div>

            <div class="atelier-card-main">
                <div class="atelier-card-border">
                    <div class="atelier-arch-photo">
                        <img src="/assets/img/demo-wedding-main.jpg" alt="" loading="eager">
                    </div>
                    <p class="atelier-card-kicker">SAVE THE DATE</p>
                    <p class="atelier-card-names">Tuấn Kiệt <span>&amp;</span> Thanh Thúy</p>
                    <p class="atelier-card-date">20 &middot; 12 &middot; 2026</p>
                    <div class="atelier-wax-seal"><span>K &amp; T</span></div>
                </div>
            </div>

            <div class="atelier-float-pill atelier-pill-top">
                <svg viewBox="0 0 20 20" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 10.5 L8 14.5 L16 6.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span><?= $e($lang->t('auth.pill_templates')) ?></span>
            </div>

            <div class="atelier-float-pill atelier-pill-bottom">
                <svg viewBox="0 0 20 20" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10 16.5 C10 16.5 3.2 12 3.2 7.2 C3.2 4.8 5 3.2 7.2 3.2 C8.6 3.2 9.5 4 10 5 C10.5 4 11.4 3.2 12.8 3.2 C15 3.2 16.8 4.8 16.8 7.2 C16.8 12 10 16.5 10 16.5 Z"/></svg>
                <span><?= $e($lang->t('auth.pill_features')) ?></span>
            </div>
        </div>

        <ul class="auth-studio-perks">
            <li>
                <svg viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="14" height="14" rx="3"/><path d="M3 8.5 H17 M8.5 8.5 V17"/></svg>
                <span><?= $e($lang->t('auth.perk_1')) ?></span>
            </li>
            <li>
                <svg viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M13.5 3.5 L16.5 6.5 L7 16 H4 V13 Z" stroke-linejoin="round"/></svg>
                <span><?= $e($lang->t('auth.perk_2')) ?></span>
            </li>
            <li>
                <svg viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="10" cy="7" r="3"/><path d="M4.5 16.5 C4.5 13.4 7 11.5 10 11.5 C13 11.5 15.5 13.4 15.5 16.5" stroke-linecap="round"/></svg>
                <span><?= $e($lang->t('auth.perk_3')) ?></span>
            </li>
        </ul>
    </div>
</aside>
