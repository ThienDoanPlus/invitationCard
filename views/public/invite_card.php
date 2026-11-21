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
$cardSize = (int) ($siteContent['card_font_size'] ?? 18);
$greetingText = $displayGreeting ?? $voice['greeting'];
$guestTitle = $invite !== null ? $voice['display_name'] : 'Quý khách';
$dateTs = $weddingDate !== '' ? strtotime($weddingDate) : false;
$dayNum = $dateTs ? date('d', $dateTs) : '20';
$monthNum = $dateTs ? date('m', $dateTs) : '12';
$yearNum = $dateTs ? date('Y', $dateTs) : '2026';
$weekdaysVi = ['Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy'];
$weekdayLabel = $dateTs ? $weekdaysVi[(int) date('w', $dateTs)] : 'Chủ nhật';
$primaryEvent = $events[0] ?? null;
$rsvpStatus = (string) ($invite['status'] ?? 'pending');
$rsvpGuests = (int) ($invite['guests'] ?? 1);
?>
<div class="invite-overlay style-<?= $e($cardStyle) ?>" data-invite-overlay role="dialog" aria-modal="true" aria-label="Thiệp mời lễ thành hôn">
    <div class="invite-stage">
        <div class="invite-envelope" data-invite-envelope style="<?= $cardColor !== '' ? '--card-text-color:' . $e($cardColor) . ';' : '' ?> --card-font-size: <?= $cardSize ?>px;">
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
                    <button type="button" class="wax-seal-btn" data-open-cover aria-label="Mở thiệp mời">
                        <span>Đ &amp; A</span>
                    </button>
                    <p class="band-kicker">KÍNH GỬI</p>
                    <p class="band-guest"><?= $e($guestTitle) ?></p>
                    <p class="band-date"><?= $e($dayNum . ' . ' . $monthNum . ' . ' . $yearNum) ?></p>
                </div>
            </div>

            <div class="invite-arch-sheet" data-arch-sheet>
                <div class="arch-sheet-inner">
                    <svg class="sheet-ornament" viewBox="0 0 180 28" width="144" height="22" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                        <path d="M12 22 C48 4, 132 4, 168 22" opacity="0.55"/>
                        <path d="M78 14 C85 8, 95 8, 102 14 C95 20, 85 20, 78 14 Z"/>
                        <circle cx="90" cy="14" r="2.2" fill="currentColor"/>
                    </svg>

                    <div class="sheet-crest" aria-hidden="true"><span>Đ &amp; A</span></div>
                    <p class="sheet-kicker"><?= $e($lang->t('Trân trọng kính mời')) ?></p>
                    <p class="sheet-greeting"><?= $e($greetingText) ?></p>
                    <p class="sheet-body"><?= $e($voice['body']) ?></p>

                    <div class="sheet-divider" aria-hidden="true"></div>

                    <p class="sheet-ceremony-label"><?= $e($lang->t('Lễ Thành Hôn')) ?></p>
                    <h2 class="sheet-couple"><?= $e($groom) ?> <span>&amp;</span> <?= $e($bride) ?></h2>

                    <p class="sheet-time-line"><?= $e($weekdayLabel) ?> &middot; <?= $e($weddingTime) ?></p>
                    <div class="sheet-date-pipes" aria-label="<?= $e($formattedDate) ?>">
                        <span><?= $e($dayNum) ?></span>
                        <i></i>
                        <span><?= $e($monthNum) ?></span>
                        <i></i>
                        <span><?= $e($yearNum) ?></span>
                    </div>
                    <?php if ($secondaryDate !== ''): ?>
                        <p class="sheet-lunar"><?= $e($secondaryDate) ?></p>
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
                                    <?= $e($lang->t('Chỉ đường bản đồ')) ?>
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
                                            ? $e($voice['display_name']) . ' sẽ tham dự (' . max(1, $rsvpGuests) . ' người)'
                                            : $e($voice['display_name']) . ' đã gửi lời chúc và báo vắng mặt' ?>
                                    </p>
                                    <button type="button" class="card-rsvp-change" data-card-rsvp-reset>Đổi câu trả lời</button>
                                </div>
                            <?php endif; ?>

                            <div class="card-rsvp-prompt" data-card-rsvp-prompt <?= ($rsvpStatus === 'yes' || $rsvpStatus === 'no') ? 'hidden' : '' ?>>
                                <p class="card-rsvp-q"><?= $e($voice['display_name']) ?> sẽ đến chung vui cùng gia đình chứ?</p>
                                <div class="card-rsvp-btns">
                                    <button type="button" class="btn btn-primary btn-xs" data-card-rsvp-choice="yes"><?= $e($lang->t('Sẽ tham dự')) ?></button>
                                    <button type="button" class="btn btn-outline btn-xs" data-card-rsvp-choice="no">Không thể đến</button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <button type="button" class="btn btn-outline sheet-enter-btn" data-enter-wedding>
                        Xem trang cưới
                    </button>
                </div>
            </div>
        </div>

        <div class="invite-stage-actions">
            <button type="button" class="invite-open-pill" data-open-cover>Chạm để mở thiệp</button>
            <button type="button" class="invite-skip-btn" data-skip-invite>Vào thẳng trang cưới</button>
        </div>
    </div>
</div>
