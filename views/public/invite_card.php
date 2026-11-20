<?php
/** @var string $cardStyle */
/** @var string $groom */
/** @var string $bride */
/** @var string $formattedDate */
/** @var array<string, string> $voice */
/** @var callable $e */
?>
<div class="invite-overlay style-<?= $e($cardStyle) ?>" data-invite-overlay role="dialog" aria-modal="true" aria-label="Thiệp mời lễ thành hôn">
    <div class="invite-stage">
        <div class="invite-envelope" data-invite-envelope>
            <div class="env-flap-top" aria-hidden="true"></div>
            <div class="env-door-left" aria-hidden="true"></div>
            <div class="env-door-right" aria-hidden="true"></div>

            <div class="invite-sheet">
                <p class="sheet-kicker">THIỆP MỜI LỄ THÀNH HÔN</p>
                <div class="sheet-monogram" aria-hidden="true">Đ &amp; A</div>
                <h2 class="sheet-couple"><?= $e($groom) ?> <span>&amp;</span> <?= $e($bride) ?></h2>
                <p class="sheet-date"><?= $e($formattedDate) ?></p>
                <div class="sheet-divider" aria-hidden="true"></div>
                <p class="sheet-greeting"><?= $e($voice['greeting']) ?></p>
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
