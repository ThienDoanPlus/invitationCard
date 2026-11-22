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
            <select class="lang-select" data-dropdown data-lang-select aria-label="Language" onchange="if(this.value){var u=new URL(window.location.href);u.searchParams.set('lang',this.value);window.location.href=u.toString();}">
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
            <div class="lp-guide-grid">
                <?php foreach ($guides as $gSlug => $guide): ?>
                    <a href="/cam-nang/<?= $e($gSlug) ?>" class="lp-card lp-guide-card">
                        <span class="lp-guide-meta"><?= $e($guide['category']) ?> &middot; <?= $e($guide['read_time']) ?></span>
                        <h3><?= $e($guide['title']) ?></h3>
                        <p><?= $e($guide['excerpt']) ?></p>
                        <span class="lp-guide-more"><?= $e($lang->t('home.guide_read')) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
