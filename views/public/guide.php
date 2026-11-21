<?php
/** @var array<string, array<string, mixed>> $guides */
/** @var array<string, mixed>|null $article */
/** @var string $articleSlug */
/** @var callable $e */
?>
<header class="lp-header">
    <div class="container lp-header-inner">
        <a href="/" class="lp-brand">
            <span class="lp-brand-mark">Đ &amp; A</span>
            <span class="lp-brand-text">invitationCard</span>
        </a>
        <nav class="lp-nav">
            <a href="/">Trang chủ</a>
            <a href="/cam-nang">Cẩm nang cưới</a>
            <a href="/thiep-cuoi">Trang cưới</a>
        </nav>
        <div class="lp-header-actions">
            <a href="/admin" class="btn btn-primary btn-sm">Quản trị</a>
        </div>
    </div>
</header>

<main class="lp-section">
    <div class="container <?= $article !== null ? 'container-narrow' : '' ?>">
        <?php if ($article !== null): ?>
            <p class="lp-kicker"><a href="/cam-nang">Cẩm nang cưới</a> / <?= $e($article['category']) ?> &middot; <?= $e($article['read_time']) ?></p>
            <h1 class="lp-article-title"><?= $e($article['title']) ?></h1>
            <p class="lp-lead"><?= $e($article['excerpt']) ?></p>

            <div class="lp-card lp-article-body">
                <?php foreach ($article['sections'] as $sec): ?>
                    <h2><?= $e($sec['heading']) ?></h2>
                    <p><?= $e($sec['body']) ?></p>
                <?php endforeach; ?>
            </div>

            <div class="lp-article-nav">
                <a href="/cam-nang" class="btn btn-outline btn-sm">Quay lại danh sách cẩm nang</a>
                <a href="/thiep-cuoi" class="btn btn-primary btn-sm">Xem trang cưới mẫu</a>
            </div>
        <?php else: ?>
            <div class="lp-section-head">
                <p class="lp-kicker">Cẩm nang cưới</p>
                <h1>Kinh nghiệm cưới hỏi cho cô dâu chú rể</h1>
                <p class="lp-section-sub">Tổng hợp kiến thức thực tế về ngân sách, lập danh sách khách mời, chọn ngày và phép lịch sự mừng cưới.</p>
            </div>
            <div class="lp-guide-grid">
                <?php foreach ($guides as $gSlug => $guide): ?>
                    <a href="/cam-nang/<?= $e($gSlug) ?>" class="lp-card lp-guide-card">
                        <span class="lp-guide-meta"><?= $e($guide['category']) ?> &middot; <?= $e($guide['read_time']) ?></span>
                        <h3><?= $e($guide['title']) ?></h3>
                        <p><?= $e($guide['excerpt']) ?></p>
                        <span class="lp-guide-more">Đọc bài viết</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
