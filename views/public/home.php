<?php
/** @var array<int, array<string, string>> $showcaseItems */
/** @var array<string, array<string, mixed>> $guides */
/** @var array<int, array{q: string, a: string}> $faqs */
/** @var callable $e */

$defaultItem = $showcaseItems[4] ?? $showcaseItems[0];
?>
<header class="lp-header">
    <div class="container lp-header-inner">
        <a href="/" class="lp-brand">
            <span class="lp-brand-mark">IC</span>
            <span class="lp-brand-text">invitationCard</span>
        </a>
        <nav class="lp-nav" aria-label="Điều hướng trang giới thiệu">
            <a href="#mau-thiep"><?= $e($lang->t('home.nav_templates')) ?></a>
            <a href="#tinh-nang"><?= $e($lang->t('home.nav_features')) ?></a>
            <a href="#cach-dung"><?= $e($lang->t('home.nav_howto')) ?></a>
            <a href="#tai-ve"><?= $e($lang->t('home.nav_deploy')) ?></a>
            <a href="#cam-nang"><?= $e($lang->t('home.nav_guide')) ?></a>
            <a href="#hoi-dap"><?= $e($lang->t('home.nav_faq')) ?></a>
        </nav>
        <div class="lp-header-actions">
            <select class="lang-select" data-dropdown data-lang-select aria-label="Language">
                <?php foreach ($supportedLangs as $lCode => $lLabel): ?>
                    <option value="<?= $e($lCode) ?>" <?= $lang->code() === $lCode ? 'selected' : '' ?>><?= $e($lLabel) ?></option>
                <?php endforeach; ?>
            </select>
            <a href="/thiep-cuoi" class="btn btn-outline btn-sm lp-hide-xs"><?= $e($lang->t('home.sample_btn')) ?></a>
            <a href="/admin/login" class="btn btn-primary btn-sm"><?= $e($lang->t('home.login_btn')) ?></a>
            <button type="button" class="lp-menu-toggle" data-lp-menu-toggle aria-expanded="false" aria-controls="lp-mobile-nav"><?= $e($lang->t('nav.menu')) ?></button>
        </div>
    </div>
    <nav class="lp-mobile-nav" id="lp-mobile-nav" hidden aria-label="Điều hướng di động">
        <a href="#mau-thiep"><?= $e($lang->t('home.nav_templates')) ?></a>
        <a href="#tinh-nang"><?= $e($lang->t('home.nav_features')) ?></a>
        <a href="#cach-dung"><?= $e($lang->t('home.nav_howto')) ?></a>
        <a href="#tai-ve"><?= $e($lang->t('home.nav_deploy')) ?></a>
        <a href="#cam-nang"><?= $e($lang->t('home.nav_guide')) ?></a>
        <a href="#hoi-dap"><?= $e($lang->t('home.nav_faq')) ?></a>
        <a href="/thiep-cuoi"><?= $e($lang->t('home.sample_btn')) ?></a>
        <a href="/admin/login"><?= $e($lang->t('home.login_btn')) ?></a>
    </nav>
</header>

<main class="lp-main">
    <section id="mau-thiep" class="lp-hero">
        <div class="container">
            <p class="lp-eyebrow"><?= $e($lang->t('home.eyebrow')) ?></p>
            <h1 class="lp-hero-title"><?= $e($lang->t('home.hero_title')) ?></h1>
            <p class="lp-hero-sub">
                <?= $e($lang->t('home.hero_sub')) ?>
            </p>

            <div class="lp-showcase-split">
                <aside class="lp-showcase-sidebar" aria-label="Danh sách 40 mẫu giao diện và thiệp VIP">
                    <div class="lp-sidebar-head">
                        <select id="lp-filter-select" class="lp-sidebar-filter" data-dropdown aria-label="Lọc danh mục mẫu thiệp">
                            <option value="all"><?= $e($lang->t('home.filter_all')) ?></option>
                            <option value="classic"><?= $e($lang->t('home.filter_classic')) ?></option>
                            <option value="vn"><?= $e($lang->t('home.filter_vn')) ?></option>
                            <option value="online"><?= $e($lang->t('home.filter_online')) ?></option>
                            <option value="vip-card"><?= $e($lang->t('home.filter_vip')) ?></option>
                        </select>
                        <div class="lp-mobile-picker-wrap">
                            <select id="lp-mobile-sample-select" data-dropdown aria-label="Chọn mẫu thiệp xem demo">
                                <?php foreach ($showcaseItems as $item): ?>
                                    <option value="<?= $e($item['key']) ?>" <?= $item['key'] === $defaultItem['key'] ? 'selected' : '' ?>>
                                        <?= $e($item['num'] . ' — ' . $item['name'] . ($item['badge'] !== '' ? ' (' . $item['badge'] . ')' : '')) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="lp-sample-listbox" id="lp-showcase-grid" role="listbox" aria-label="Chọn mẫu thiệp">
                        <?php foreach ($showcaseItems as $item): ?>
                            <?php
                            $numInt = (int) $item['num'];
                            $group = $numInt <= 10 ? 'classic' : ($numInt <= 20 ? 'vn' : ($numInt <= 30 ? 'online' : 'vip-card'));
                            $isDefault = $item['key'] === $defaultItem['key'];
                            ?>
                            <button type="button"
                                    role="option"
                                    aria-selected="<?= $isDefault ? 'true' : 'false' ?>"
                                    class="lp-sample-row <?= $isDefault ? 'is-active' : '' ?>"
                                    style="--item-accent: <?= $e($item['accent']) ?>"
                                    data-lp-item
                                    data-lp-key="<?= $e($item['key']) ?>"
                                    data-lp-group="<?= $e($group) ?>"
                                    data-lp-name="<?= $e($item['name']) ?>"
                                    data-lp-slug="<?= $e($item['demo_slug']) ?>"
                                    data-lp-preview="<?= $e($item['preview_url']) ?>"
                                    data-lp-open="<?= $e($item['open_url']) ?>"
                                    data-lp-desc="<?= $e($item['description']) ?>">
                                <span class="lp-row-num"><?= $e($item['num']) ?></span>
                                <span class="lp-row-main">
                                    <span class="lp-row-name"><?= $e($item['name']) ?></span>
                                    <?php if ($item['badge'] !== ''): ?>
                                        <span class="lp-row-badge <?= $item['badge'] === 'Mới' ? 'is-new' : '' ?>"><?= $e($item['badge']) ?></span>
                                    <?php endif; ?>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </aside>

                <div class="lp-preview-shell" id="lp-preview-shell">
                    <div class="lp-preview-bar">
                        <div class="lp-browser-dots" aria-hidden="true">
                            <span></span><span></span><span></span>
                        </div>
                        <div class="lp-browser-url" id="lp-preview-url"><?= $e($defaultItem['demo_slug']) ?>.invitationcard</div>
                        <div class="lp-preview-tools">
                            <div class="lp-viewport-toggle" role="group" aria-label="Chế độ xem khung hình">
                                <button type="button" class="is-active" data-lp-viewport="desktop" title="Xem theo tỉ lệ Desktop (1440×900)">Desktop</button>
                                <button type="button" data-lp-viewport="mobile" title="Xem mô phỏng iPhone 14 Pro Max (430×932)">Mobile</button>
                            </div>
                            <a href="<?= $e($defaultItem['open_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-xs" id="lp-open-demo-btn">
                                <?= $e($lang->t('home.open_demo_prefix')) ?> <?= $e($defaultItem['name']) ?>
                            </a>
                        </div>
                    </div>
                    <div class="lp-preview-stage is-desktop" id="lp-preview-stage">
                        <div class="lp-device-frame" id="lp-device-frame">
                            <span class="iphone-btn iphone-btn-mute" aria-hidden="true"></span>
                            <span class="iphone-btn iphone-btn-vol-up" aria-hidden="true"></span>
                            <span class="iphone-btn iphone-btn-vol-down" aria-hidden="true"></span>
                            <span class="iphone-btn iphone-btn-power" aria-hidden="true"></span>
                            <div class="lp-device-screen">
                                <div class="iphone-status-bar" aria-hidden="true">
                                    <span class="iphone-time">09:41</span>
                                    <span class="iphone-dynamic-island"></span>
                                    <span class="iphone-signal">5G &middot; 100%</span>
                                </div>
                                <iframe id="lp-preview-iframe"
                                        src="<?= $e($defaultItem['preview_url']) ?>"
                                        title="Xem trước giao diện thiệp cưới trực tiếp"
                                        loading="lazy"></iframe>
                                <div class="iphone-home-indicator" aria-hidden="true"><span></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="lp-preview-foot">
                        <p id="lp-preview-desc"><?= $e($defaultItem['description']) ?></p>
                        <p class="lp-preview-note">
                            <?= $e($lang->t('home.preview_note_1')) ?> <a href="/admin/login"><?= $e($lang->t('home.preview_note_admin')) ?></a> <?= $e($lang->t('home.preview_note_or')) ?> <a href="/thiep-cuoi"><?= $e($lang->t('home.preview_note_sample')) ?></a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tinh-nang" class="lp-section lp-section--alt">
        <div class="container">
            <div class="lp-feature-row">
                <div class="lp-feature-copy">
                    <p class="lp-kicker"><?= $e($lang->t('home.feat1_kicker')) ?></p>
                    <h2><?= $e($lang->t('home.feat1_title')) ?></h2>
                    <ul class="lp-check-list">
                        <li><?= $e($lang->t('home.feat1_li1')) ?></li>
                        <li><?= $e($lang->t('home.feat1_li2')) ?></li>
                        <li><?= $e($lang->t('home.feat1_li3')) ?></li>
                        <li><?= $e($lang->t('home.feat1_li4')) ?></li>
                    </ul>
                    <a href="/admin/onboarding" class="btn btn-outline btn-sm"><?= $e($lang->t('home.feat1_cta')) ?></a>
                </div>
                <figure class="lp-feature-visual lp-visual-card">
                    <img src="<?= $e($asset('assets/img/landing/feat-editor.svg')) ?>"
                         alt="<?= $e($lang->t('home.feat1_title')) ?>"
                         loading="lazy">
                </figure>
            </div>

            <div class="lp-feature-row lp-feature-row--reverse">
                <div class="lp-feature-copy">
                    <p class="lp-kicker"><?= $e($lang->t('home.feat2_kicker')) ?></p>
                    <h2><?= $e($lang->t('home.feat2_title')) ?></h2>
                    <ul class="lp-check-list">
                        <li><?= $e($lang->t('home.feat2_li1')) ?></li>
                        <li><?= $e($lang->t('home.feat2_li2')) ?></li>
                        <li><?= $e($lang->t('home.feat2_li3')) ?></li>
                        <li><?= $e($lang->t('home.feat2_li4')) ?></li>
                    </ul>
                    <a href="/admin/guests" class="btn btn-outline btn-sm"><?= $e($lang->t('home.feat2_cta')) ?></a>
                </div>
                <figure class="lp-feature-visual lp-visual-card">
                    <img src="<?= $e($asset('assets/img/landing/feat-rsvp.svg')) ?>"
                         alt="<?= $e($lang->t('home.feat2_title')) ?>"
                         loading="lazy">
                </figure>
            </div>

            <div class="lp-feature-row">
                <div class="lp-feature-copy">
                    <p class="lp-kicker"><?= $e($lang->t('home.feat3_kicker')) ?></p>
                    <h2><?= $e($lang->t('home.feat3_title')) ?></h2>
                    <p class="lp-lead"><?= $e($lang->t('home.feat3_lead')) ?></p>
                </div>
                <figure class="lp-feature-visual lp-visual-card">
                    <img src="<?= $e($asset('assets/img/landing/feat-mobile.svg')) ?>"
                         alt="<?= $e($lang->t('home.feat3_title')) ?>"
                         loading="lazy">
                </figure>
            </div>
        </div>
    </section>

    <section id="cach-dung" class="lp-section">
        <div class="container">
            <div class="lp-section-head">
                <p class="lp-kicker"><?= $e($lang->t('home.howto_kicker')) ?></p>
                <h2><?= $e($lang->t('home.howto_title')) ?></h2>
            </div>
            <div class="lp-steps-3">
                <article class="lp-card lp-step-card lp-step-card--visual">
                    <div class="lp-media-frame">
                        <img src="<?= $e($asset('assets/img/landing/step-01.svg')) ?>" alt="<?= $e($lang->t('home.step1_title')) ?>" loading="lazy">
                    </div>
                    <div class="lp-visual-card-body">
                        <h3><?= $e($lang->t('home.step1_title')) ?></h3>
                        <p><?= $e($lang->t('home.step1_body')) ?></p>
                    </div>
                </article>
                <article class="lp-card lp-step-card lp-step-card--visual">
                    <div class="lp-media-frame">
                        <img src="<?= $e($asset('assets/img/landing/step-02.svg')) ?>" alt="<?= $e($lang->t('home.step2_title')) ?>" loading="lazy">
                    </div>
                    <div class="lp-visual-card-body">
                        <h3><?= $e($lang->t('home.step2_title')) ?></h3>
                        <p><?= $e($lang->t('home.step2_body')) ?></p>
                    </div>
                </article>
                <article class="lp-card lp-step-card lp-step-card--visual">
                    <div class="lp-media-frame">
                        <img src="<?= $e($asset('assets/img/landing/step-03.svg')) ?>" alt="<?= $e($lang->t('home.step3_title')) ?>" loading="lazy">
                    </div>
                    <div class="lp-visual-card-body">
                        <h3><?= $e($lang->t('home.step3_title')) ?></h3>
                        <p><?= $e($lang->t('home.step3_body')) ?></p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="tai-ve" class="lp-section lp-section--alt">
        <div class="container">
            <div class="lp-section-head">
                <p class="lp-kicker"><?= $e($lang->t('home.deploy_kicker')) ?></p>
                <h2><?= $e($lang->t('home.deploy_title')) ?></h2>
                <p class="lp-section-sub"><?= $e($lang->t('home.deploy_sub')) ?></p>
            </div>
            <div class="lp-deploy-grid">
                <article class="lp-card lp-deploy-card lp-deploy-card--visual">
                    <div class="lp-media-frame lp-media-frame--deploy">
                        <img src="<?= $e($asset('assets/img/landing/deploy-windows.svg')) ?>" alt="Windows — scripts/run_windows.bat" loading="lazy">
                    </div>
                    <div class="lp-visual-card-body lp-deploy-card-foot">
                        <a href="/admin/onboarding" class="btn btn-outline btn-sm btn-block"><?= $e($lang->t('home.feat1_cta')) ?></a>
                    </div>
                </article>
                <article class="lp-card lp-deploy-card lp-deploy-card--visual">
                    <div class="lp-media-frame lp-media-frame--deploy">
                        <img src="<?= $e($asset('assets/img/landing/deploy-macos.svg')) ?>" alt="macOS / Linux — bash scripts/run_mac.sh" loading="lazy">
                    </div>
                    <div class="lp-visual-card-body lp-deploy-card-foot">
                        <a href="/thiep-cuoi" class="btn btn-outline btn-sm btn-block"><?= $e($lang->t('home.sample_btn')) ?></a>
                    </div>
                </article>
                <article class="lp-card lp-deploy-card lp-deploy-card--visual lp-deploy-card--featured">
                    <div class="lp-media-frame lp-media-frame--deploy">
                        <img src="<?= $e($asset('assets/img/landing/deploy-docker.svg')) ?>" alt="Docker &amp; NAS — docker compose up -d" loading="lazy">
                    </div>
                    <div class="lp-visual-card-body lp-deploy-card-foot">
                        <a href="/admin/login" class="btn btn-primary btn-sm btn-block"><?= $e($lang->t('home.login_btn')) ?></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="cam-nang" class="lp-section">
        <div class="container">
            <div class="lp-section-head">
                <p class="lp-kicker"><?= $e($lang->t('home.guide_kicker')) ?></p>
                <h2><?= $e($lang->t('home.guide_title')) ?></h2>
            </div>

            <div class="lp-guide-grid lp-guide-grid--visual">
                <?php foreach ($guides as $gSlug => $guide): ?>
                    <a href="/cam-nang/<?= $e($gSlug) ?>"
                       class="lp-guide-cover-card"
                       aria-label="<?= $e($guide['title']) ?>">
                        <img src="<?= $e($asset((string) ($guide['image'] ?? 'assets/img/landing/guide-kinh-nghiem.jpg'))) ?>"
                             alt="<?= $e($guide['title']) ?>"
                             loading="lazy">
                        <span class="lp-guide-cover-badge"><?= $e($guide['category']) ?> &middot; <?= $e($guide['read_time']) ?></span>
                        <span class="lp-guide-cover-overlay">
                            <strong><?= $e($guide['title']) ?></strong>
                            <em><?= $e($lang->t('home.guide_read')) ?></em>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="lp-center-cta">
                <a href="/cam-nang" class="btn btn-outline"><?= $e($lang->t('home.guide_all_cta')) ?></a>
            </div>
        </div>
    </section>

    <section id="hoi-dap" class="lp-section lp-section--alt">
        <div class="container container-narrow">
            <div class="lp-section-head">
                <p class="lp-kicker"><?= $e($lang->t('home.faq_kicker')) ?></p>
                <h2><?= $e($lang->t('home.faq_title')) ?></h2>
            </div>

            <div class="lp-faq-list">
                <?php foreach ($faqs as $fIdx => $faq): ?>
                    <details class="lp-faq-item" <?= $fIdx === 0 ? 'open' : '' ?>>
                        <summary><?= $e($faq['q']) ?></summary>
                        <p><?= $e($faq['a']) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="ung-ho" class="lp-section">
        <div class="container">
            <div class="lp-section-head">
                <p class="lp-kicker"><?= $e($lang->t('home.support_kicker')) ?></p>
                <h2><?= $e($lang->t('home.support_title')) ?></h2>
            </div>

            <div class="lp-support-grid">
                <article class="lp-card lp-support-card">
                    <h3><?= $e($lang->t('gift.title')) ?></h3>
                    <p>VietQR Napas 247</p>
                    <a href="/thiep-cuoi#mung-cuoi" class="btn btn-outline btn-sm"><?= $e($lang->t('home.sample_btn')) ?></a>
                </article>
                <article class="lp-card lp-support-card">
                    <h3><?= $e($lang->t('card.reopen_fab')) ?></h3>
                    <p>3D Interactive Invitation</p>
                    <a href="/thiep-cuoi?mau=gatefold&amp;xem=khach" class="btn btn-outline btn-sm"><?= $e($lang->t('hero.open_card')) ?></a>
                </article>
                <article class="lp-card lp-support-card">
                    <h3><?= $e($lang->t('home.preview_note_admin')) ?></h3>
                    <p>RSVP · Tables · Gallery · Excel</p>
                    <a href="/admin/login" class="btn btn-primary btn-sm"><?= $e($lang->t('home.login_btn')) ?></a>
                </article>
            </div>
        </div>
    </section>
</main>

<footer class="lp-footer">
    <div class="container lp-footer-inner">
        <p><strong>invitationCard</strong> &mdash; <?= $e($lang->t('home.footer_desc')) ?></p>
        <div class="lp-footer-links">
            <a href="/thiep-cuoi"><?= $e($lang->t('home.sample_btn')) ?></a>
            <a href="/gui-anh"><?= $e($lang->t('nav.upload')) ?></a>
            <a href="/trinh-chieu"><?= $e($lang->t('guest_photo.slideshow')) ?></a>
            <a href="/cam-nang"><?= $e($lang->t('home.nav_guide')) ?></a>
            <a href="/admin/login"><?= $e($lang->t('home.login_btn')) ?></a>
        </div>
    </div>
</footer>

<button type="button"
        class="lp-back-top"
        id="lp-back-top"
        data-back-top
        aria-label="Lên đầu trang"
        title="Lên đầu trang">
    <svg class="lp-back-top-ring" viewBox="0 0 48 48" aria-hidden="true">
        <circle class="lp-back-top-track" cx="24" cy="24" r="21"/>
        <circle class="lp-back-top-progress" cx="24" cy="24" r="21" data-back-top-progress/>
    </svg>
    <svg class="lp-back-top-arrow" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M10 15.5 V4.5 M5.2 9.2 L10 4.4 L14.8 9.2"/>
    </svg>
</button>
