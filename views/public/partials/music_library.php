<?php
/**
 * Thư viện nhạc nền dùng chung cho Trang cưới (#am-nhac, Popover bên phải) và Cài đặt (/admin/settings#nhac-nen).
 * Ưu tiên hiển thị toàn bộ nhạc MP3 có sẵn trong thư mục public/assets/music.
 *
 * @var array<int, array{key: string, slug: string, file: string, title: string, artist: string, credit: string, url: string, popular_slug: string}> $localTracks
 * @var array<string, array{title: string, credit: string, badge: string}> $builtinTracks
 * @var array<int, array{slug: string, title: string, artist: string, youtube_url: string}> $popularTracks
 * @var array<int, array{id: string, file: string, title: string, popular_slug: string, url: string}> $uploadedTracks
 * @var array{mode: string, key: string, title: string, url: string, upload_id: string} $activeTrack
 * @var bool $canManageMusic
 * @var callable $e
 */

$localTracksList = $localTracks ?? \InvitationCard\Services\MusicCatalogService::localTracks();

$uploadedByPopular = [];
foreach ($uploadedTracks as $up) {
    if ($up['popular_slug'] !== '') {
        $uploadedByPopular[$up['popular_slug']] = $up;
    }
}

$svgPlay = '<svg class="ml-ic-play" viewBox="0 0 16 16" width="13" height="13" fill="currentColor" aria-hidden="true"><polygon points="4,2.5 13.5,8 4,13.5"/></svg>';
$svgPause = '<svg class="ml-ic-pause" viewBox="0 0 16 16" width="13" height="13" fill="currentColor" aria-hidden="true"><rect x="3.5" y="2.8" width="3.2" height="10.4" rx="0.8"/><rect x="9.3" y="2.8" width="3.2" height="10.4" rx="0.8"/></svg>';
$svgTrash = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 4.2 H13.5 M6 4.2 V2.6 H10 V4.2 M4.2 4.2 L4.8 13.2 H11.2 L11.8 4.2 M6.7 6.8 V10.8 M9.3 6.8 V10.8"/></svg>';
$svgUpload = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2.5 V10.5 M4.8 5.6 L8 2.4 L11.2 5.6 M2.5 11.5 V13.2 H13.5 V11.5"/></svg>';
?>
<div class="music-library" data-music-library data-can-manage="<?= $canManageMusic ? '1' : '0' ?>">
    <?php if ($canManageMusic): ?>
        <input type="file" class="sr-file-input" data-music-library-file accept=".mp3,.m4a,.ogg,audio/*">
    <?php endif; ?>

    <div class="music-lib-list" data-music-track-list role="listbox" aria-label="Danh sách bài hát cưới có sẵn">
        <?php foreach ($localTracksList as $loc): ?>
            <?php $isAct = ($activeTrack['mode'] === 'local' && $activeTrack['key'] === $loc['key']); ?>
            <div class="ml-row ml-row--local <?= $isAct ? 'is-selected' : '' ?>"
                 role="option"
                 aria-selected="<?= $isAct ? 'true' : 'false' ?>"
                 data-music-item
                 data-track-kind="local"
                 data-track-key="<?= $e($loc['key']) ?>"
                 data-track-url="<?= $e($loc['url']) ?>"
                 data-track-title="<?= $e($loc['title']) ?>">
                <button type="button" class="ml-row-main" data-music-select>
                    <span class="ml-row-title"><?= $e($loc['title']) ?></span>
                    <span class="ml-row-credit ml-row-credit--local"><?= $e($loc['credit']) ?></span>
                </button>
                <div class="ml-row-actions">
                    <button type="button"
                            class="ml-icon-btn ml-play-btn"
                            data-music-preview
                            aria-label="Nghe thử <?= $e($loc['title']) ?>"
                            title="Phát / Tạm dừng">
                        <?= $svgPlay . $svgPause ?>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>

        <?php foreach ($uploadedTracks as $up): ?>
            <?php $isAct = ($activeTrack['mode'] === 'upload' && $activeTrack['upload_id'] === $up['id']); ?>
            <div class="ml-row ml-row--uploaded <?= $isAct ? 'is-selected' : '' ?>"
                 role="option"
                 aria-selected="<?= $isAct ? 'true' : 'false' ?>"
                 data-music-item
                 data-track-kind="upload"
                 data-track-key="<?= $e('upload:' . $up['id']) ?>"
                 data-upload-id="<?= $e($up['id']) ?>"
                 data-upload-url="<?= $e($up['url']) ?>"
                 data-popular-slug="<?= $e($up['popular_slug']) ?>"
                 data-track-title="<?= $e($up['title']) ?>">
                <button type="button" class="ml-row-main" data-music-select>
                    <span class="ml-row-title"><?= $e($up['title']) ?></span>
                    <span class="ml-row-credit ml-row-credit--uploaded">Bạn tải lên</span>
                </button>
                <div class="ml-row-actions">
                    <button type="button"
                            class="ml-icon-btn ml-play-btn"
                            data-music-preview
                            aria-label="Nghe thử <?= $e($up['title']) ?>"
                            title="Phát / Tạm dừng">
                        <?= $svgPlay . $svgPause ?>
                    </button>
                    <?php if ($canManageMusic): ?>
                        <button type="button"
                                class="ml-icon-btn ml-delete-btn"
                                data-music-delete="<?= $e($up['id']) ?>"
                                aria-label="Xóa <?= $e($up['title']) ?>"
                                title="Xóa bài hát">
                            <?= $svgTrash ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($builtinTracks)): ?>
        <details class="ml-classic-group" <?= $localTracksList === [] || $activeTrack['mode'] === 'builtin' ? 'open' : '' ?>>
            <summary>Nhạc không lời cổ điển (<?= count($builtinTracks) ?> bản)</summary>
            <div class="music-lib-list ml-classic-list" role="listbox" aria-label="Nhạc không lời cổ điển">
                <?php foreach ($builtinTracks as $bKey => $bMeta): ?>
                    <?php $isAct = ($activeTrack['mode'] === 'builtin' && $activeTrack['key'] === $bKey); ?>
                    <div class="ml-row <?= $isAct ? 'is-selected' : '' ?>"
                         role="option"
                         aria-selected="<?= $isAct ? 'true' : 'false' ?>"
                         data-music-item
                         data-track-kind="builtin"
                         data-track-key="<?= $e($bKey) ?>"
                         data-track-title="<?= $e($bMeta['title']) ?>">
                        <button type="button" class="ml-row-main" data-music-select>
                            <span class="ml-row-title"><?= $e($bMeta['title']) ?></span>
                            <span class="ml-row-credit"><?= $e($bMeta['credit']) ?></span>
                        </button>
                        <div class="ml-row-actions">
                            <button type="button"
                                    class="ml-icon-btn ml-play-btn"
                                    data-music-preview
                                    aria-label="Nghe thử <?= $e($bMeta['title']) ?>"
                                    title="Phát / Tạm dừng">
                                <?= $svgPlay . $svgPause ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </details>
    <?php endif; ?>

    <?php if ($canManageMusic): ?>
        <?php if (!empty($popularTracks)): ?>
            <div class="ml-popular-block">
                <div class="ml-popular-head">
                    <h4>Gợi ý tải thêm</h4>
                    <p>Bấm 1 bài rồi chọn file MP3 trên máy bạn</p>
                </div>
                <div class="ml-popular-list">
                    <?php foreach ($popularTracks as $pop): ?>
                        <?php $hasUp = isset($uploadedByPopular[$pop['slug']]); ?>
                        <div class="ml-pop-row <?= $hasUp ? 'is-uploaded' : '' ?>"
                             data-popular-row="<?= $e($pop['slug']) ?>"
                             data-popular-title="<?= $e($pop['title'] . ' — ' . $pop['artist']) ?>">
                            <button type="button" class="ml-pop-pick" data-popular-pick>
                                <span class="ml-pop-info">
                                    <strong class="ml-pop-title"><?= $e($pop['title']) ?></strong>
                                    <span class="ml-pop-artist"><?= $e($pop['artist']) ?></span>
                                </span>
                                <span class="ml-pop-status" data-popular-status><?= $hasUp ? 'Đã tải lên' : 'Cần tải bài' ?></span>
                            </button>
                            <a href="<?= $e($pop['youtube_url']) ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="ml-pop-yt">Nghe thử</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="ml-upload-footer">
            <button type="button" class="ml-upload-btn" data-music-upload-trigger>
                <?= $svgUpload ?>
                <span>+ Tải bài hát lên (MP3, M4A &middot; tối đa 20 MB)</span>
            </button>
            <p class="ml-legal-note">Thư viện đang dùng trực tiếp kho nhạc MP3 có sẵn và cho phép tải thêm bài cá nhân.</p>
        </div>
    <?php endif; ?>
</div>
