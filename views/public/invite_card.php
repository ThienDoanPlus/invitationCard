<?php
/** @var string $cardStyle */
/** @var string $groom */
/** @var string $bride */
/** @var string $weddingDate */
/** @var string $weddingTime */
/** @var string $formattedDate */
/** @var string $secondaryDate */
/** @var array<string, mixed>|null $invite */
/** @var array<string, string> $voice */
/** @var string $displayGreeting */
/** @var array<int, array<string, mixed>> $events */
/** @var array<string, mixed> $siteContent */
/** @var callable $e */
/** @var callable $csrf */

$cardColor = (string) ($siteContent['card_text_color'] ?? '');
$customTextColor = trim((string) ($siteContent['custom_text_color'] ?? ''));
$cardSize = (int) ($siteContent['card_font_size'] ?? 18);
$cardFontScale = round(max(14, min(32, $cardSize)) / 18, 4);
$ceremonyLabel = trim((string) ($siteContent['ceremony_title'] ?? '')) ?: $lang->t('hero.ceremony');
$greetingText = $displayGreeting ?? $voice['greeting'];
$guestTitle = $invite !== null ? $voice['display_name'] : 'Quý khách';
$dateTs = $weddingDate !== '' ? strtotime($weddingDate) : false;
$dayNum = $dateTs ? date('d', $dateTs) : '20';
$monthNum = $dateTs ? date('m', $dateTs) : '12';
$yearNum = $dateTs ? date('Y', $dateTs) : '2026';
$weekdayLabel = $lang->weekdayName($dateTs ? (int) date('w', $dateTs) : 0);
$primaryEvent = $events[0] ?? null;
$rsvpStatus = (string) ($invite['status'] ?? 'pending');
$rsvpGuests = (int) ($invite['guests'] ?? 1);
$isAutoOpen = !isset($autoOpenCard) || $autoOpenCard;
$vipCardStyles = [
    'art-deco-gala', 'lacquer-silk', 'pearl-box', 'cinema-ticket', 'provence-postcard',
    'zen-letter', 'velvet-rose-box', 'glass-frost', 'mediterranean-arch', 'emerald-box',
];
$isVipCard = in_array($cardStyle, $vipCardStyles, true);
$cardGroomInit = $groomInit ?? 'Đ';
$cardBrideInit = $brideInit ?? 'A';
$cardHeroUrl = $heroDisplayUrl ?? '/assets/img/demo-wedding-main.jpg';
$cardDotDate = $dotDate ?? ($dayNum . '.' . $monthNum . '.' . $yearNum);
$vipGuestDisplay = $invite !== null ? $voice['display_name'] : 'Quý khách';
?>
<div class="invite-overlay style-<?= $e($cardStyle) ?><?= $isVipCard ? ' is-vip-sheet is-opened' : '' ?><?= $isAutoOpen ? '' : ' is-dismissed' ?><?= $customTextColor !== '' ? ' has-custom-card-color' : '' ?>" data-invite-overlay role="dialog" aria-modal="true" aria-label="Thiệp mời lễ thành hôn">
    <div class="invite-stage">
        <div class="invite-envelope" data-invite-envelope style="<?= $customTextColor !== '' ? '--card-text-color:' . $e($customTextColor) . ';' : ((!$isVipCard && $cardColor !== '') ? '--card-text-color:' . $e($cardColor) . ';' : '') ?> --card-font-size: <?= $cardSize ?>px; --card-font-scale: <?= $cardFontScale ?>;">
            <?php if (!$isVipCard): ?>
            <div class="env-cover" data-env-cover>
                <div class="env-door env-door-left" aria-hidden="true">
                    <div class="env-door-inner"></div>
                </div>
                <div class="env-door env-door-right" aria-hidden="true">
                    <div class="env-door-inner"></div>
                </div>
                <div class="env-flap-top" aria-hidden="true"></div>

                <div class="env-cover-art" aria-hidden="true">
                    <svg viewBox="0 0 260 360" fill="none" stroke="currentColor" stroke-width="0.9">
                        <rect x="14" y="14" width="232" height="332" rx="4" opacity="0.5"/>
                        <path d="M36 332 V136 C36 74, 224 74, 224 136 V332" opacity="0.65"/>
                        <path d="M74 96 C98 68, 162 68, 186 96" opacity="0.55"/>
                        <circle cx="130" cy="64" r="4" fill="currentColor" opacity="0.6"/>
                    </svg>
                </div>

                <div class="env-belly-band" data-open-cover>
                    <button type="button" class="wax-seal-btn" data-open-cover aria-label="<?= $e($lang->t('hero.open_card')) ?>">
                        <span><span data-mono-groom><?= $e($cardGroomInit) ?></span> &amp; <span data-mono-bride><?= $e($cardBrideInit) ?></span></span>
                    </button>
                    <p class="band-kicker"><?= $e($lang->t('card.to')) ?></p>
                    <p class="band-guest"><?= $e($guestTitle) ?></p>
                    <p class="band-date"><?= $e($dayNum . ' . ' . $monthNum . ' . ' . $yearNum) ?></p>
                </div>
            </div>
            <?php endif; ?>

            <div class="invite-arch-sheet" data-arch-sheet>
                <div class="arch-sheet-inner">
                    <?php if ($isVipCard): ?>
                        <?php
                        $heroDisplayUrl = $cardHeroUrl;
                        $groomInit = $cardGroomInit;
                        $brideInit = $cardBrideInit;
                        $dotDate = $cardDotDate;
                        require __DIR__ . '/partials/vip_card_header.php';
                        ?>
                    <?php else: ?>
                        <svg class="sheet-ornament" viewBox="0 0 180 28" width="144" height="22" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                            <path d="M12 22 C48 4, 132 4, 168 22" opacity="0.55"/>
                            <path d="M78 14 C85 8, 95 8, 102 14 C95 20, 85 20, 78 14 Z"/>
                            <circle cx="90" cy="14" r="2.2" fill="currentColor"/>
                        </svg>
                        <div class="sheet-crest" aria-hidden="true"><span><span data-mono-groom><?= $e($cardGroomInit) ?></span> &amp; <span data-mono-bride><?= $e($cardBrideInit) ?></span></span></div>
                    <?php endif; ?>

                    <p class="sheet-kicker"><?= $e($lang->t('card.cordially')) ?></p>
                    <p class="sheet-greeting"><?= $e($isVipCard ? $vipGuestDisplay : $greetingText) ?></p>
                    <p class="sheet-body"><?= $e($voice['body']) ?></p>

                    <div class="sheet-divider" aria-hidden="true"></div>

                    <p class="sheet-ceremony-label" data-mirror-field="ceremony_title"><?= $e($ceremonyLabel) ?></p>
                    <h2 class="sheet-couple"><b style="font-weight:inherit" data-mirror-field="groom_name"><?= $e($groom) ?></b> <span>&amp;</span> <b style="font-weight:inherit" data-mirror-field="bride_name"><?= $e($bride) ?></b></h2>

                    <p class="sheet-time-line" data-ceremony-weekday><?= $e($weekdayLabel) ?> &middot; <?= $e($weddingTime) ?></p>
                    <div class="sheet-date-pipes" aria-label="<?= $e($formattedDate) ?>">
                        <span data-cal-day><?= $e($dayNum) ?></span>
                        <i></i>
                        <span data-cal-month><?= $e($monthNum) ?></span>
                        <i></i>
                        <span data-cal-year><?= $e($yearNum) ?></span>
                    </div>
                    <?php if ($secondaryDate !== ''): ?>
                        <p class="sheet-lunar" data-wedding-lunar-display><?= $e($secondaryDate) ?></p>
                    <?php endif; ?>

                    <?php if ($primaryEvent !== null): ?>
                        <div class="sheet-dashed-rule" aria-hidden="true"></div>
                        <div class="sheet-venue-block">
                            <p class="sheet-venue-title">
                                <?= $e($primaryEvent['title'] ?? 'Tiệc cưới') ?> &middot; <?= $e($primaryEvent['time'] ?? $weddingTime) ?>
                            </p>
                            <p class="sheet-venue-name"><?= $e($primaryEvent['venue'] ?? '') ?></p>
                            <p class="sheet-venue-addr"><?= $e($primaryEvent['address'] ?? '') ?></p>
                            <?php if (!empty($primaryEvent['map_url'])): ?>
                                <a href="<?= $e($primaryEvent['map_url']) ?>" target="_blank" rel="noopener noreferrer" class="sheet-map-link">
                                    <?= $e($lang->t('venue.directions')) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($invite !== null && ($settings['rsvp_enabled'] ?? '1') === '1'): ?>
                        <div class="sheet-dashed-rule" aria-hidden="true"></div>
                        <div class="sheet-inline-rsvp" data-card-rsvp data-invite-id="<?= (int) $invite['id'] ?>">
                            <?php if ($rsvpStatus === 'yes' || $rsvpStatus === 'no'): ?>
                                <div class="card-rsvp-done" data-card-rsvp-done>
                                    <p class="card-rsvp-status">
                                        <?= $rsvpStatus === 'yes'
                                            ? $e($voice['display_name']) . ' — ' . $e($lang->t('rsvp.yes')) . ' (' . max(1, $rsvpGuests) . ')'
                                            : $e($voice['display_name']) . ' — ' . $e($lang->t('card.decline_short')) ?>
                                    </p>
                                    <button type="button" class="card-rsvp-change" data-card-rsvp-reset><?= $e($lang->t('card.change_reply')) ?></button>
                                </div>
                            <?php endif; ?>

                            <div class="card-rsvp-prompt" data-card-rsvp-prompt <?= ($rsvpStatus === 'yes' || $rsvpStatus === 'no') ? 'hidden' : '' ?>>
                                <p class="card-rsvp-q"><?= $e($lang->t('rsvp.title')) ?> — <?= $e($voice['display_name']) ?></p>
                                <div class="card-rsvp-btns">
                                    <button type="button" class="btn btn-primary btn-xs" data-card-rsvp-choice="yes"><?= $e($lang->t('rsvp.yes')) ?></button>
                                    <button type="button" class="btn btn-outline btn-xs" data-card-rsvp-choice="no"><?= $e($lang->t('card.decline_short')) ?></button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <button type="button" class="btn btn-outline sheet-enter-btn" data-enter-wedding>
                        <?= $e($lang->t('card.enter_site')) ?>
                    </button>
                </div>
            </div>
        </div>

        <div class="invite-stage-actions">
            <button type="button" class="invite-open-pill" data-open-cover><?= $e($lang->t('card.tap_open')) ?></button>
            <button type="button" class="invite-skip-btn" data-skip-invite><?= $e($lang->t('card.skip')) ?></button>
        </div>
    </div>
</div>
