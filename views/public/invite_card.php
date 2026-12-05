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
$cardGroomInit = $groomInit ?? 'K';
$cardBrideInit = $brideInit ?? 'T';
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
                    <svg viewBox="0 0 360 500" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <!-- Khung viền kép hoàng gia -->
                        <rect x="14" y="14" width="332" height="472" rx="8" opacity="0.58"/>
                        <rect x="22" y="22" width="316" height="456" rx="5" opacity="0.34" stroke-dasharray="3 4"/>

                        <!-- 4 góc hoa văn Baroque đối xứng -->
                        <g opacity="0.82" stroke-width="1.15">
                            <path d="M26 78 C26 42, 42 26, 78 26 M26 56 C38 44, 44 38, 56 26 M32 32 C42 36, 46 42, 42 52 C34 48, 30 42, 32 32 Z"/>
                            <circle cx="46" cy="46" r="2.2" fill="currentColor" stroke="none"/>
                            <path d="M334 78 C334 42, 318 26, 282 26 M334 56 C322 44, 316 38, 304 26 M328 32 C318 36, 314 42, 318 52 C326 48, 330 42, 328 32 Z"/>
                            <circle cx="314" cy="46" r="2.2" fill="currentColor" stroke="none"/>
                            <path d="M26 422 C26 458, 42 474, 78 474 M26 444 C38 456, 44 462, 56 474 M32 468 C42 464, 46 458, 42 448 C34 452, 30 458, 32 468 Z"/>
                            <circle cx="46" cy="454" r="2.2" fill="currentColor" stroke="none"/>
                            <path d="M334 422 C334 458, 318 474, 282 474 M334 444 C322 456, 316 462, 304 474 M328 468 C318 464, 314 458, 318 448 C326 452, 330 458, 328 468 Z"/>
                            <circle cx="314" cy="454" r="2.2" fill="currentColor" stroke="none"/>
                        </g>

                        <!-- Cổng vòm cung đình kép & đỉnh hoa văn vương miện -->
                        <path d="M44 454 V178 C44 82, 316 82, 316 178 V454" opacity="0.72" stroke-width="1.2"/>
                        <path d="M56 446 V182 C56 98, 304 98, 304 182 V446" opacity="0.42" stroke-width="0.9"/>
                        <path d="M104 114 C132 76, 228 76, 256 114" opacity="0.65"/>

                        <!-- Nhánh nguyệt quế & hoa đối xứng trên đỉnh vòm -->
                        <g opacity="0.8">
                            <path d="M180 44 L185 58 L199 63 L185 68 L180 82 L175 68 L161 63 L175 58 Z" fill="currentColor" stroke="none" opacity="0.75"/>
                            <circle cx="180" cy="63" r="3" fill="currentColor"/>
                            <path d="M158 66 C134 62, 112 72, 92 92" stroke-width="1.1"/>
                            <path d="M202 66 C226 62, 248 72, 268 92" stroke-width="1.1"/>
                            <ellipse cx="138" cy="64" rx="8" ry="3.2" transform="rotate(-12 138 64)" fill="currentColor" stroke="none" opacity="0.65"/>
                            <ellipse cx="118" cy="74" rx="7.5" ry="3" transform="rotate(-30 118 74)" fill="currentColor" stroke="none" opacity="0.65"/>
                            <ellipse cx="222" cy="64" rx="8" ry="3.2" transform="rotate(12 222 64)" fill="currentColor" stroke="none" opacity="0.65"/>
                            <ellipse cx="242" cy="74" rx="7.5" ry="3" transform="rotate(30 242 74)" fill="currentColor" stroke="none" opacity="0.65"/>
                        </g>

                        <!-- Điểm nhấn kim cương hai bên sườn -->
                        <polygon points="34,244 40,250 34,256 28,250" fill="currentColor" stroke="none" opacity="0.55"/>
                        <polygon points="326,244 332,250 326,256 320,250" fill="currentColor" stroke="none" opacity="0.55"/>
                        <path d="M34 210 V236 M34 264 V290 M326 210 V236 M326 264 V290" opacity="0.4"/>
                    </svg>
                </div>

                <div class="env-belly-band" data-open-cover>
                    <button type="button" class="wax-seal-btn" data-open-cover aria-label="<?= $e($lang->t('hero.open_card')) ?>">
                        <span><span data-mono-groom><?= $e($cardGroomInit) ?></span> &amp; <span data-mono-bride><?= $e($cardBrideInit) ?></span></span>
                    </button>
                    <span class="band-trim band-trim--top" aria-hidden="true"></span>
                    <p class="band-kicker"><?= $e($lang->t('card.to')) ?></p>
                    <p class="band-guest"><?= $e($guestTitle) ?></p>
                    <p class="band-date"><?= $e($dayNum . ' . ' . $monthNum . ' . ' . $yearNum) ?></p>
                    <span class="band-trim band-trim--bottom" aria-hidden="true"></span>
                </div>
            </div>
            <?php endif; ?>

            <div class="invite-arch-sheet" data-arch-sheet>
                <div class="arch-sheet-inner">
                    <!-- Họa tiết góc hoa văn trang hoàng cho tờ thiệp -->
                    <?php if (!$isVipCard): ?>
                        <svg class="sheet-corner is-tl" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 60 V14 C4 8, 8 4, 14 4 H60"/>
                            <path d="M12 46 C12 24, 24 12, 46 12"/>
                            <path d="M14 26 C18 18, 22 14, 30 12"/>
                            <path d="M14 14 C20 18, 22 24, 18 30 C12 26, 10 20, 14 14 Z" fill="currentColor" stroke="none" opacity="0.42"/>
                            <circle cx="24" cy="24" r="2.2" fill="currentColor" stroke="none"/>
                        </svg>
                        <svg class="sheet-corner is-tr" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 60 V14 C4 8, 8 4, 14 4 H60"/>
                            <path d="M12 46 C12 24, 24 12, 46 12"/>
                            <path d="M14 26 C18 18, 22 14, 30 12"/>
                            <path d="M14 14 C20 18, 22 24, 18 30 C12 26, 10 20, 14 14 Z" fill="currentColor" stroke="none" opacity="0.42"/>
                            <circle cx="24" cy="24" r="2.2" fill="currentColor" stroke="none"/>
                        </svg>
                    <?php endif; ?>
                    <svg class="sheet-corner is-bl" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 60 V14 C4 8, 8 4, 14 4 H60"/>
                        <path d="M12 46 C12 24, 24 12, 46 12"/>
                        <path d="M14 26 C18 18, 22 14, 30 12"/>
                        <path d="M14 14 C20 18, 22 24, 18 30 C12 26, 10 20, 14 14 Z" fill="currentColor" stroke="none" opacity="0.42"/>
                        <circle cx="24" cy="24" r="2.2" fill="currentColor" stroke="none"/>
                    </svg>
                    <svg class="sheet-corner is-br" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 60 V14 C4 8, 8 4, 14 4 H60"/>
                        <path d="M12 46 C12 24, 24 12, 46 12"/>
                        <path d="M14 26 C18 18, 22 14, 30 12"/>
                        <path d="M14 14 C20 18, 22 24, 18 30 C12 26, 10 20, 14 14 Z" fill="currentColor" stroke="none" opacity="0.42"/>
                        <circle cx="24" cy="24" r="2.2" fill="currentColor" stroke="none"/>
                    </svg>

                    <?php if ($isVipCard): ?>
                        <?php
                        $heroDisplayUrl = $cardHeroUrl;
                        $groomInit = $cardGroomInit;
                        $brideInit = $cardBrideInit;
                        $dotDate = $cardDotDate;
                        require __DIR__ . '/partials/vip_card_header.php';
                        ?>
                    <?php else: ?>
                        <svg class="sheet-ornament" viewBox="0 0 260 52" width="236" height="46" fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 42 C64 12, 196 12, 242 42" opacity="0.42"/>
                            <path d="M36 38 C76 18, 184 18, 224 38" opacity="0.28" stroke-dasharray="2 4"/>
                            <!-- Vương miện hoa & lá đối xứng -->
                            <path d="M130 6 L134 17 L145 21 L134 25 L130 36 L126 25 L115 21 L126 17 Z" fill="currentColor" stroke="none" opacity="0.88"/>
                            <path d="M110 23 C94 14, 74 16, 54 28" stroke-width="1.2"/>
                            <path d="M150 23 C166 14, 186 16, 206 28" stroke-width="1.2"/>
                            <ellipse cx="94" cy="18" rx="7.5" ry="3" transform="rotate(-14 94 18)" fill="currentColor" stroke="none" opacity="0.65"/>
                            <ellipse cx="76" cy="22" rx="6.5" ry="2.6" transform="rotate(-24 76 22)" fill="currentColor" stroke="none" opacity="0.52"/>
                            <ellipse cx="166" cy="18" rx="7.5" ry="3" transform="rotate(14 166 18)" fill="currentColor" stroke="none" opacity="0.65"/>
                            <ellipse cx="184" cy="22" rx="6.5" ry="2.6" transform="rotate(24 184 22)" fill="currentColor" stroke="none" opacity="0.52"/>
                            <circle cx="48" cy="31" r="2.2" fill="currentColor" stroke="none" opacity="0.6"/>
                            <circle cx="212" cy="31" r="2.2" fill="currentColor" stroke="none" opacity="0.6"/>
                        </svg>
                        <div class="sheet-crest-row" aria-hidden="true">
                            <svg class="sheet-crest-sprig is-left" viewBox="0 0 64 28" width="56" height="24" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round">
                                <path d="M60 14 C44 14, 24 10, 6 16"/>
                                <ellipse cx="42" cy="11" rx="6" ry="2.4" transform="rotate(-16 42 11)" fill="currentColor" stroke="none" opacity="0.65"/>
                                <ellipse cx="26" cy="11" rx="5.5" ry="2.2" transform="rotate(-10 26 11)" fill="currentColor" stroke="none" opacity="0.55"/>
                                <ellipse cx="34" cy="18" rx="5.5" ry="2.2" transform="rotate(18 34 18)" fill="currentColor" stroke="none" opacity="0.5"/>
                            </svg>
                            <div class="sheet-crest"><span><span data-mono-groom><?= $e($cardGroomInit) ?></span> &amp; <span data-mono-bride><?= $e($cardBrideInit) ?></span></span></div>
                            <svg class="sheet-crest-sprig is-right" viewBox="0 0 64 28" width="56" height="24" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round">
                                <path d="M4 14 C20 14, 40 10, 58 16"/>
                                <ellipse cx="22" cy="11" rx="6" ry="2.4" transform="rotate(16 22 11)" fill="currentColor" stroke="none" opacity="0.65"/>
                                <ellipse cx="38" cy="11" rx="5.5" ry="2.2" transform="rotate(10 38 11)" fill="currentColor" stroke="none" opacity="0.55"/>
                                <ellipse cx="30" cy="18" rx="5.5" ry="2.2" transform="rotate(-18 30 18)" fill="currentColor" stroke="none" opacity="0.5"/>
                            </svg>
                        </div>
                    <?php endif; ?>

                    <p class="sheet-kicker"><?= $e($lang->t('card.cordially')) ?></p>
                    <p class="sheet-greeting"><?= $e($isVipCard ? $vipGuestDisplay : $greetingText) ?></p>
                    <p class="sheet-body"><?= $e($voice['body']) ?></p>

                    <div class="sheet-divider" aria-hidden="true">
                        <svg viewBox="0 0 240 22" width="210" height="20" fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round">
                            <path d="M6 11 H86 M154 11 H234" opacity="0.45"/>
                            <path d="M92 11 C100 4, 110 4, 116 11 C110 18, 100 18, 92 11 Z" opacity="0.65"/>
                            <path d="M148 11 C140 4, 130 4, 124 11 C130 18, 140 18, 148 11 Z" opacity="0.65"/>
                            <polygon points="120,3 128,11 120,19 112,11" fill="currentColor" stroke="none" opacity="0.88"/>
                            <circle cx="80" cy="11" r="1.8" fill="currentColor" stroke="none"/>
                            <circle cx="160" cy="11" r="1.8" fill="currentColor" stroke="none"/>
                        </svg>
                    </div>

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

                    <div class="sheet-bottom-ornament" aria-hidden="true">
                        <svg viewBox="0 0 220 24" width="196" height="22" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round">
                            <path d="M14 12 C48 12, 72 6, 98 12 M206 12 C172 12, 148 6, 122 12" opacity="0.5"/>
                            <path d="M110 4 C115 9, 115 15, 110 20 C105 15, 105 9, 110 4 Z" fill="currentColor" stroke="none" opacity="0.78"/>
                            <circle cx="96" cy="12" r="2" fill="currentColor" stroke="none" opacity="0.55"/>
                            <circle cx="124" cy="12" r="2" fill="currentColor" stroke="none" opacity="0.55"/>
                        </svg>
                    </div>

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
