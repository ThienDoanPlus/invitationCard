<?php
/** @var array<string, array<string, mixed>> $guides */
/** @var array<string, mixed>|null $article */
/** @var string $articleSlug */
/** @var callable $e */
?>
<header class="lp-header">
    <div class="container lp-header-inner">
        <a href="/" class="lp-brand">
            <span class="lp-brand-mark">IC</span>
            <span class="lp-brand-text">invitationCard</span>
        </a>
        <nav class="lp-nav">
            <a href="/"><?= $e($lang->t('nav.home')) ?></a>
            <a href="/cam-nang"><?= $e($lang->t('home.nav_guide')) ?></a>
            <a href="/thiep-cuoi"><?= $e($lang->t('home.sample_btn')) ?></a>
        </nav>
        <div class="lp-header-actions">
            <select class="lang-select" data-dropdown data-lang-select aria-label="Language">
                <?php foreach ($supportedLangs as $lCode => $lLabel): ?>
                    <option value="<?= $e($lCode) ?>" <?= $lang->code() === $lCode ? 'selected' : '' ?>><?= $e($lLabel) ?></option>
                <?php endforeach; ?>
            </select>
            <a href="/admin/login" class="btn btn-primary btn-sm"><?= $e($lang->t('home.login_btn')) ?></a>
        </div>
    </div>
</header>

<main class="lp-section">
    <div class="container <?= $article !== null ? 'container-narrow' : '' ?>">
        <?php if ($article !== null): ?>
            <p class="lp-kicker"><a href="/cam-nang"><?= $e($lang->t('home.guide_kicker')) ?></a> / <?= $e($article['category']) ?> &middot; <?= $e($article['read_time']) ?></p>
            <h1 class="lp-article-title"><?= $e($article['title']) ?></h1>
            <p class="lp-lead"><?= $e($article['excerpt']) ?></p>

            <?php if (!empty($article['image'])): ?>
                <figure class="lp-article-cover">
                    <img src="<?= $e($asset((string) $article['image'])) ?>" alt="<?= $e($article['title']) ?>">
                </figure>
            <?php endif; ?>

            <div class="lp-card lp-article-body">
                <?php foreach ($article['sections'] as $sec): ?>
                    <h2><?= $e($sec['heading']) ?></h2>
                    <p><?= $e($sec['body']) ?></p>
                <?php endforeach; ?>
            </div>

            <div class="lp-article-nav">
                <a href="/cam-nang" class="btn btn-outline btn-sm"><?= $e($lang->t('home.guide_back')) ?></a>
                <a href="/thiep-cuoi" class="btn btn-primary btn-sm"><?= $e($lang->t('home.sample_btn')) ?></a>
            </div>
        <?php else: ?>
            <div class="lp-section-head">
                <p class="lp-kicker"><?= $e($lang->t('home.guide_kicker')) ?></p>
                <h1><?= $e($lang->t('home.guide_title')) ?></h1>
                <p class="lp-section-sub"><?= $e($lang->t('home.footer_desc')) ?></p>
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
        <?php endif; ?>
    </div>
</main>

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
