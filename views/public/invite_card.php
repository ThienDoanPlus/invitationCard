<?php
/** @var string $cardStyle */
/** @var string $groom */
/** @var string $bride */
/** @var string $formattedDate */
/** @var array<string, string> $voice */
/** @var string $displayGreeting */
/** @var array<string, mixed> $siteContent */
/** @var callable $e */
$cardColor = (string) ($siteContent['card_text_color'] ?? '#2A241B');
$cardSize = (int) ($siteContent['card_font_size'] ?? 18);
$greetingText = $displayGreeting ?? $voice['greeting'];
?>
<div class="invite-overlay style-<?= $e($cardStyle) ?>" data-invite-overlay role="dialog" aria-modal="true" aria-label="Thiệp mời lễ thành hôn">
    <div class="invite-stage">
        <div class="invite-envelope" data-invite-envelope style="--card-text-color: <?= $e($cardColor) ?>; --card-font-size: <?= $cardSize ?>px;">
            <div class="env-flap-top" aria-hidden="true"></div>
            <div class="env-door-left" aria-hidden="true"></div>
            <div class="env-door-right" aria-hidden="true"></div>

            <div class="invite-sheet">
                <p class="sheet-kicker"><?= $e($lang->t('Trân trọng kính mời')) ?></p>
                <svg class="sheet-ornament" viewBox="0 0 180 24" width="140" height="20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                    <path d="M6 12 H66 M114 12 H174" opacity="0.55"/>
                    <path d="M74 12 C82 4, 98 4, 106 12 C98 20, 82 20, 74 12 Z"/>
                    <circle cx="90" cy="12" r="2.5" fill="currentColor"/>
                </svg>
                <div class="sheet-monogram" aria-hidden="true">Đ &amp; A</div>
                <h2 class="sheet-couple"><?= $e($groom) ?> <span>&amp;</span> <?= $e($bride) ?></h2>
                <p class="sheet-date"><?= $e($formattedDate) ?></p>
                <div class="sheet-divider" aria-hidden="true"></div>
                <p class="sheet-greeting"><?= $e($greetingText) ?></p>
                <p class="sheet-body"><?= $e($voice['body']) ?></p>
                <button type="button" class="btn btn-primary sheet-open-btn" data-open-invite>
                    <?= $e($lang->t('Mở Thiệp Mời')) ?>
                </button>
            </div>

            <button type="button" class="wax-seal-btn" data-open-invite aria-label="Mở thiệp mời">
                <span>ĐA</span>
            </button>
        </div>
        <button type="button" class="invite-skip-btn" data-skip-invite>Vào thẳng trang cưới</button>
    </div>
</div>
