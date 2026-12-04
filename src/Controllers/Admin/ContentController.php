<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\AlbumModel;
use InvitationCard\Models\InviteModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Services\ImageService;
use InvitationCard\Services\LunarCalendar;
use InvitationCard\Services\MapResolverService;
use InvitationCard\Services\MusicCatalogService;
use InvitationCard\Services\SanitizerService;
use InvitationCard\Services\SiteConfigService;

/**
 * Quản lý chỉnh sửa bản nháp (draft_content) và xuất bản (published_content) theo đúng nguyên tắc tách biệt dữ liệu.
 */
final class ContentController extends Controller
{
    private const INLINE_FIELDS = [
        'groom_name', 'bride_name', 'groom_parents', 'bride_parents',
        'groom_bio', 'bride_bio', 'hero_subtitle', 'opening_quote',
        'closing_note', 'gift_title', 'gift_note', 'wedding_date', 'wedding_time',
        'wedding_lunar_text', 'ceremony_title', 'ceremony_announce', 'ceremony_sub',
        'ceremony_month_prefix', 'cd_label_days', 'cd_label_hours', 'cd_label_minutes', 'cd_label_seconds',
    ];

    private const ALLOWED_SLOTS = ['hero', 'hero_left', 'hero_right', 'groom', 'bride', 'event', 'quote'];

    private const ALLOWED_EFFECTS = ['none', 'petals', 'lotus', 'lanterns', 'gold', 'snow', 'stars', 'leaves', 'bubbles'];

    public function inlineSave(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $field = $this->request->input('field');
        if (!in_array($field, self::INLINE_FIELDS, true)) {
            Response::json(['ok' => false, 'error' => 'Trường nội dung không hợp lệ.'], 422);
        }

        $cleanValue = SanitizerService::cleanText($this->request->rawInput('value'), 600);
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $siteConfig->patchDraft([$field => $cleanValue]);

        Response::json([
            'ok' => true,
            'field' => $field,
            'value' => $cleanValue,
            'unpublished' => $siteConfig->hasUnpublishedChanges(),
        ]);
    }

    /**
     * Cập nhật ngày Dương lịch, giờ cử hành lễ cưới, tự động quy đổi Âm lịch và trả dữ liệu đồng bộ cho giao diện.
     */
    public function saveDateTime(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $date = trim($this->request->input('wedding_date'));
        $time = trim($this->request->input('wedding_time'));
        $customLunar = SanitizerService::cleanText($this->request->rawInput('wedding_lunar_text'), 160);

        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m) || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            Response::json(['ok' => false, 'error' => 'Ngày cưới không hợp lệ (định dạng YYYY-MM-DD).'], 422);
        }
        if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $time)) {
            Response::json(['ok' => false, 'error' => 'Giờ lễ cưới không hợp lệ (định dạng HH:MM).'], 422);
        }

        $lunar = LunarCalendar::fromSolarString($date);
        $culturalDate = $this->lang->formatCulturalDate($date);
        $autoLunarText = $culturalDate['secondary'] !== ''
            ? $culturalDate['secondary']
            : ($lunar !== null ? 'Nhằm ' . $lunar['formatted'] . ' (Âm lịch)' : '');
        $finalLunarText = $customLunar !== '' ? $customLunar : $autoLunarText;

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $siteConfig->patchDraft([
            'wedding_date' => $date,
            'wedding_time' => $time,
            'wedding_lunar' => $lunar ? $lunar['formatted'] : '',
            'wedding_lunar_text' => $customLunar,
        ]);

        $ts = (int) strtotime($date);
        $dayNum = date('d', $ts);
        $monthNum = date('m', $ts);
        $yearNum = date('Y', $ts);
        $weekday = $this->lang->weekdayName((int) date('w', $ts));

        Response::json([
            'ok' => true,
            'wedding_date' => $date,
            'wedding_time' => $time,
            'weekday' => $weekday,
            'day' => $dayNum,
            'month' => $monthNum,
            'year' => $yearNum,
            'slash_date' => $dayNum . '/' . $monthNum . '/' . $yearNum,
            'dot_date' => $dayNum . '.' . $monthNum . '.' . $yearNum,
            'formatted_date' => $culturalDate['primary'] !== '' ? $culturalDate['primary'] : ($dayNum . ' . ' . $monthNum . ' . ' . $yearNum),
            'lunar_text' => $finalLunarText,
            'countdown_iso' => $date . 'T' . $time . ':00+07:00',
            'unpublished' => $siteConfig->hasUnpublishedChanges(),
        ]);
    }

    /**
     * Trả về HTML lớp thiệp mở đầu (invite_card.php) theo kiểu thiệp vừa chọn để xem trước ngay trên trang cưới.
     */
    public function cardPreview(): void
    {
        $this->requireAdmin();

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $siteContent = $siteConfig->draft();
        $cardStyles = $this->app->config('card_styles', []);
        $cardStyle = trim($this->request->query('card_style', (string) ($siteContent['card_style'] ?? 'wax-seal')));
        if (!isset($cardStyles[$cardStyle])) {
            $cardStyle = 'wax-seal';
        }

        $groom = (string) ($siteContent['groom_name'] ?? $this->settings->get('groom_name', 'Nguyễn Thiện Đoan'));
        $bride = (string) ($siteContent['bride_name'] ?? $this->settings->get('bride_name', 'Nguyễn Thị Tuyết Anh'));
        $weddingDate = (string) ($siteContent['wedding_date'] ?? $this->settings->get('wedding_date', '2026-12-20'));
        $weddingTime = (string) ($siteContent['wedding_time'] ?? $this->settings->get('wedding_time', '11:00'));
        $weddingLunar = LunarCalendar::fromSolarString($weddingDate);
        $culturalDate = $this->lang->formatCulturalDate($weddingDate);
        $formattedDate = $culturalDate['primary'] ?? ($weddingDate !== '' ? date('d . m . Y', (int) strtotime($weddingDate)) : '');
        $customLunar = trim((string) ($siteContent['wedding_lunar_text'] ?? ''));
        $secondaryDate = $customLunar !== ''
            ? $customLunar
            : ($culturalDate['secondary'] ?? ($weddingLunar !== null ? 'Nhằm ' . $weddingLunar['formatted'] . ' (Âm lịch)' : ''));

        $slotImages = (array) ($siteContent['slot_images'] ?? []);
        $heroDisplayUrl = '/assets/img/demo-wedding-main.jpg';
        if (!empty($slotImages['hero']['file_key'])) {
            $heroDisplayUrl = ImageService::url(
                (string) $slotImages['hero']['file_key'],
                'm',
                (string) ($slotImages['hero']['ext'] ?? 'jpg')
            );
        }

        $groomInit = SanitizerService::extractInitial($groom, 'Đ');
        $brideInit = SanitizerService::extractInitial($bride, 'A');
        $events = (array) ($siteContent['events'] ?? $this->settings->events());
        $invite = null;
        $voice = InviteModel::buildVoice(null);
        $displayGreeting = $this->lang->formatInternationalGreeting('', $voice['greeting']);
        $settings = $this->settings->all();
        $lang = $this->lang;
        $autoOpenCard = true;
        $e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
        $csrf = fn (): string => '<input type="hidden" name="_csrf" value="' . $e($this->app->session()->csrfToken()) . '">';

        ob_start();
        require $this->app->basePath('views/public/invite_card.php');
        $html = (string) ob_get_clean();

        Response::json([
            'ok' => true,
            'card_style' => $cardStyle,
            'html' => $html,
        ]);
    }

    public function updateAppearance(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $draft = $siteConfig->draft();
        $themes = $this->app->config('themes', []);
        $cardStyles = $this->app->config('card_styles', []);

        $theme = $this->request->input('theme');
        if ($theme !== '' && isset($themes[$theme])) {
            $draft['theme'] = $theme;
        }

        $cardStyle = $this->request->input('card_style');
        if ($cardStyle !== '' && isset($cardStyles[$cardStyle])) {
            $draft['card_style'] = $cardStyle;
        }

        $cardColorReset = $this->request->input('card_text_color_reset') === '1';
        $cardColor = $this->request->input('card_text_color');
        if ($cardColorReset) {
            $draft['custom_text_color'] = '';
            $draft['card_text_color'] = '#2A241B';
        } elseif ($cardColor !== '') {
            $cleanColor = SanitizerService::cleanColor($cardColor);
            $draft['card_text_color'] = $cleanColor;
            $draft['custom_text_color'] = $cleanColor;
        }

        $cardSize = $this->request->input('card_font_size');
        if ($cardSize !== '' && is_numeric($cardSize)) {
            $draft['card_font_size'] = max(14, min(32, (int) $cardSize));
        }

        $effect = $this->request->input('effect');
        if ($effect !== '' && in_array($effect, self::ALLOWED_EFFECTS, true)) {
            $draft['effect'] = $effect;
        }

        $storyEnabled = $this->request->input('story_enabled');
        if (in_array($storyEnabled, ['0', '1'], true)) {
            $draft['blocks']['story'] = $storyEnabled === '1';
        }

        $siteConfig->saveDraft($draft);

        $published = $this->request->input('is_published');
        if ($published === '1') {
            $siteConfig->publish();
        } elseif ($published === '0') {
            $this->settings->set('is_published', '0');
        }

        if ($this->request->isAjax()) {
            Response::json([
                'ok' => true,
                'unpublished' => $siteConfig->hasUnpublishedChanges(),
            ]);
        }

        $this->app->session()->flash('success', 'Đã lưu cấu hình giao diện vào bản nháp.');
        Response::redirect('/admin');
    }

    public function updateBlock(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $block = $this->request->input('block');
        if (!array_key_exists($block, SiteConfigService::STANDARD_BLOCKS)) {
            Response::json(['ok' => false, 'error' => 'Khối nội dung không hợp lệ.'], 422);
        }

        $visible = $this->request->input('visible') === '1';
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $draft = $siteConfig->draft();
        $draft['blocks'][$block] = $visible;
        $siteConfig->saveDraft($draft);

        Response::json([
            'ok' => true,
            'block' => $block,
            'visible' => $visible,
            'unpublished' => $siteConfig->hasUnpublishedChanges(),
        ]);
    }

    public function publish(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $siteConfig->publish();

        if ($this->request->isAjax()) {
            Response::json(['ok' => true, 'message' => 'Đã xuất bản toàn bộ nội dung mới cho khách mời.']);
        }

        $this->app->session()->flash('success', 'Đã xuất bản trang cưới cho khách mời.');
        Response::redirect('/thiep-cuoi');
    }

    public function uploadSlotImage(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $slot = $this->request->input('slot');
        $isStorySlot = preg_match('/^story:(\d+)$/', $slot, $storyMatch) === 1;
        if (!$isStorySlot && !in_array($slot, self::ALLOWED_SLOTS, true)) {
            Response::json(['ok' => false, 'error' => 'Vị trí ảnh không hợp lệ.'], 422);
        }

        $file = $this->request->file('photo') ?? $this->request->file('file');
        if ($file === null) {
            Response::json(['ok' => false, 'error' => 'Không nhận được dữ liệu tệp ảnh (vui lòng kiểm tra dung lượng tối đa 25 MB).'], 400);
        }
        $uploadErr = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadErr !== UPLOAD_ERR_OK) {
            $errMap = [
                UPLOAD_ERR_INI_SIZE => 'Ảnh vượt quá giới hạn dung lượng máy chủ cho phép.',
                UPLOAD_ERR_FORM_SIZE => 'Ảnh vượt quá giới hạn dung lượng biểu mẫu.',
                UPLOAD_ERR_PARTIAL => 'Tệp ảnh mới tải lên một phần, vui lòng thử lại.',
                UPLOAD_ERR_NO_FILE => 'Vui lòng chọn một tệp ảnh hợp lệ.',
                UPLOAD_ERR_NO_TMP_DIR => 'Máy chủ thiếu thư mục tạm để nhận ảnh.',
                UPLOAD_ERR_CANT_WRITE => 'Máy chủ không có quyền ghi tệp tạm.',
            ];
            Response::json(['ok' => false, 'error' => $errMap[$uploadErr] ?? 'Tải ảnh thất bại (mã lỗi ' . $uploadErr . ').'], 400);
        }

        $maxMb = (int) $this->app->config('app.upload_max_mb', 25);
        $processed = ImageService::processUpload((string) $file['tmp_name'], $maxMb, 'photos', false);
        if (!$processed['ok']) {
            Response::json(['ok' => false, 'error' => $processed['error']], $processed['code']);
        }

        $url = ImageService::url($processed['file_key'], 'm', $processed['ext']);
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $draft = $siteConfig->draft();

        if ($isStorySlot) {
            $idx = (int) $storyMatch[1];
            if (!isset($draft['stories'][$idx])) {
                ImageService::removePhoto($processed['file_key'], $processed['ext']);
                Response::json(['ok' => false, 'error' => 'Cột mốc câu chuyện không tồn tại.'], 404);
            }
            $draft['stories'][$idx]['file_key'] = $processed['file_key'];
            $draft['stories'][$idx]['ext'] = $processed['ext'];
            $draft['stories'][$idx]['x'] = 50;
            $draft['stories'][$idx]['y'] = 50;
            $draft['stories'][$idx]['zoom'] = 1.0;
        } else {
            $draft['slot_images'][$slot] = [
                'file_key' => $processed['file_key'],
                'ext' => $processed['ext'],
                'x' => 50,
                'y' => 50,
                'pos_x' => 50,
                'pos_y' => 50,
                'zoom' => 1.0,
            ];
        }

        $siteConfig->saveDraft($draft);

        Response::json([
            'ok' => true,
            'slot' => $slot,
            'url' => $url,
            'file_key' => $processed['file_key'],
            'ext' => $processed['ext'],
            'unpublished' => $siteConfig->hasUnpublishedChanges(),
        ]);
    }

    public function saveSlotPosition(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $slot = $this->request->input('slot');
        $posX = max(0, min(100, (int) round((float) $this->request->input('pos_x', '50'))));
        $posY = max(0, min(100, (int) round((float) $this->request->input('pos_y', '50'))));
        $zoom = max(1.0, min(3.0, round((float) $this->request->input('zoom', '1.0'), 2)));

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $draft = $siteConfig->draft();

        if (preg_match('/^story:(\d+)$/', $slot, $m) === 1) {
            $idx = (int) $m[1];
            if (!isset($draft['stories'][$idx])) {
                Response::json(['ok' => false, 'error' => 'Cột mốc không tồn tại.'], 404);
            }
            $draft['stories'][$idx]['x'] = $posX;
            $draft['stories'][$idx]['y'] = $posY;
            $draft['stories'][$idx]['pos_x'] = $posX;
            $draft['stories'][$idx]['pos_y'] = $posY;
            $draft['stories'][$idx]['zoom'] = $zoom;
            $siteConfig->saveDraft($draft);
            Response::json(['ok' => true, 'pos_x' => $posX, 'pos_y' => $posY, 'zoom' => $zoom]);
        }

        if (!in_array($slot, self::ALLOWED_SLOTS, true) || !isset($draft['slot_images'][$slot])) {
            Response::json(['ok' => false, 'error' => 'Vị trí ảnh chưa có dữ liệu.'], 404);
        }

        $draft['slot_images'][$slot]['x'] = $posX;
        $draft['slot_images'][$slot]['y'] = $posY;
        $draft['slot_images'][$slot]['pos_x'] = $posX;
        $draft['slot_images'][$slot]['pos_y'] = $posY;
        $draft['slot_images'][$slot]['zoom'] = $zoom;
        $siteConfig->saveDraft($draft);

        Response::json([
            'ok' => true,
            'pos_x' => $posX,
            'pos_y' => $posY,
            'zoom' => $zoom,
            'unpublished' => $siteConfig->hasUnpublishedChanges(),
        ]);
    }

    public function saveMusicAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $presets = MusicCatalogService::presetLabels();
        $preset = $this->request->input('music_preset');
        $uploadId = $this->request->input('upload_id');
        $deleteUploadId = $this->request->input('delete_upload_id');
        $file = $this->request->file('music');
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $uploaded = MusicCatalogService::uploadedTracks($this->settings);
        $mediaDir = $this->app->basePath('storage/uploads/media');

        // 1. Xóa một bài hát người dùng đã tải lên
        if ($deleteUploadId !== '') {
            $removed = null;
            $remaining = [];
            foreach ($uploaded as $item) {
                if ($item['id'] === $deleteUploadId && $removed === null) {
                    $removed = $item;
                } else {
                    $remaining[] = $item;
                }
            }
            if ($removed === null) {
                Response::json(['ok' => false, 'error' => 'Không tìm thấy bài hát cần xóa.'], 404);
            }
            @unlink($mediaDir . '/' . basename($removed['file']));
            MusicCatalogService::saveUploadedTracks($this->settings, $remaining);

            $fallbackKey = MusicCatalogService::defaultKey();
            $fallbackLocal = str_starts_with($fallbackKey, 'local:') ? MusicCatalogService::findLocalTrack($fallbackKey) : null;
            $fallbackTitle = $fallbackLocal !== null
                ? $fallbackLocal['title']
                : (string) ($presets[$fallbackKey] ?? $presets['canon-in-d']);
            $fallbackUrl = $fallbackLocal !== null ? $fallbackLocal['url'] : '';

            $wasActive = basename($this->settings->get('music_file')) === basename($removed['file'])
                || ((string) ($siteConfig->draft()['music_preset'] ?? '')) === 'upload:' . $removed['id'];
            if ($wasActive) {
                $this->settings->setMany([
                    'music_file' => '',
                    'music_title' => $fallbackLocal !== null ? $fallbackTitle : '',
                    'music_preset' => $fallbackKey,
                ]);
                $siteConfig->patchDraft(['music_preset' => $fallbackKey]);
            }

            Response::json([
                'ok' => true,
                'deleted_id' => $removed['id'],
                'popular_slug' => $removed['popular_slug'],
                'was_active' => $wasActive,
                'fallback_preset' => $fallbackKey,
                'fallback_title' => $fallbackTitle,
                'fallback_url' => $fallbackUrl,
                'unpublished' => $siteConfig->hasUnpublishedChanges(),
                'message' => 'Đã xóa bài hát khỏi danh sách tải lên.',
            ]);
        }

        // 2. Chọn phát một bài hát người dùng đã tải lên
        if ($uploadId !== '') {
            $found = null;
            foreach ($uploaded as $item) {
                if ($item['id'] === $uploadId) {
                    $found = $item;
                    break;
                }
            }
            if ($found === null) {
                Response::json(['ok' => false, 'error' => 'Không tìm thấy bài hát đã tải lên.'], 404);
            }
            $presetKey = 'upload:' . $found['id'];
            $this->settings->setMany([
                'music_file' => $found['file'],
                'music_title' => $found['title'],
                'music_preset' => $presetKey,
            ]);
            $siteConfig->patchDraft(['music_preset' => $presetKey]);

            Response::json([
                'ok' => true,
                'track' => $found,
                'url' => $found['url'],
                'title' => $found['title'],
                'music_preset' => $presetKey,
                'unpublished' => $siteConfig->hasUnpublishedChanges(),
                'message' => 'Đã chọn bài hát: ' . $found['title'],
            ]);
        }

        // 3. Tải lên tệp MP3 / M4A / OGG mới (tùy chọn gắn kèm bài hát cưới phổ biến)
        if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            if ((int) ($file['size'] ?? 0) > 20 * 1024 * 1024) {
                Response::json(['ok' => false, 'error' => 'Tệp nhạc vượt quá giới hạn 20 MB.'], 413);
            }
            $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
            if (!in_array($ext, ['mp3', 'm4a', 'ogg'], true)) {
                Response::json(['ok' => false, 'error' => 'Chỉ hỗ trợ tệp âm thanh MP3, M4A hoặc OGG.'], 400);
            }
            if (!is_dir($mediaDir)) {
                mkdir($mediaDir, 0775, true);
            }
            $fileName = bin2hex(random_bytes(16)) . '.' . $ext;
            if (!move_uploaded_file((string) $file['tmp_name'], $mediaDir . '/' . $fileName)) {
                Response::json(['ok' => false, 'error' => 'Không thể lưu tệp nhạc lên máy chủ.'], 500);
            }

            $popularSlug = preg_replace('/[^a-z0-9-]/', '', strtolower($this->request->input('popular_slug'))) ?? '';
            $title = SanitizerService::cleanText($this->request->rawInput('music_title'), 100)
                ?: SanitizerService::cleanText(pathinfo((string) $file['name'], PATHINFO_FILENAME), 100);
            $newId = substr($fileName, 0, 12);
            $newTrack = [
                'id' => $newId,
                'file' => $fileName,
                'title' => $title,
                'popular_slug' => $popularSlug,
                'url' => '/media/audio/' . rawurlencode($fileName),
            ];

            // Nếu tải lại cho cùng 1 bài hát phổ biến thì thay tệp cũ gọn gàng
            $filtered = [];
            foreach ($uploaded as $existing) {
                if ($popularSlug !== '' && $existing['popular_slug'] === $popularSlug) {
                    @unlink($mediaDir . '/' . basename($existing['file']));
                    continue;
                }
                $filtered[] = $existing;
            }
            $filtered[] = $newTrack;
            MusicCatalogService::saveUploadedTracks($this->settings, $filtered);

            $presetKey = 'upload:' . $newId;
            $this->settings->setMany([
                'music_file' => $fileName,
                'music_title' => $title,
                'music_preset' => $presetKey,
            ]);
            $siteConfig->patchDraft(['music_preset' => $presetKey]);

            Response::json([
                'ok' => true,
                'track' => $newTrack,
                'url' => $newTrack['url'],
                'title' => $title,
                'music_preset' => $presetKey,
                'unpublished' => $siteConfig->hasUnpublishedChanges(),
                'message' => 'Đã tải lên và kích hoạt: ' . $title,
            ]);
        }

        // 4. Chọn bài hát MP3 có sẵn trong thư mục public/assets/music
        if ($preset !== '' && str_starts_with($preset, 'local:')) {
            $localTrack = MusicCatalogService::findLocalTrack($preset);
            if ($localTrack !== null) {
                $siteConfig->patchDraft(['music_preset' => $localTrack['key']]);
                $this->settings->setMany([
                    'music_preset' => $localTrack['key'],
                    'music_file' => '',
                    'music_title' => $localTrack['title'],
                ]);
                Response::json([
                    'ok' => true,
                    'mode' => 'local',
                    'music_preset' => $localTrack['key'],
                    'url' => $localTrack['url'],
                    'title' => $localTrack['title'],
                    'unpublished' => $siteConfig->hasUnpublishedChanges(),
                    'message' => 'Đã chọn nhạc nền: ' . $localTrack['title'],
                ]);
            }
        }

        // 5. Chọn 1 trong 12 bản nhạc bản quyền tự do có sẵn hoặc tắt nhạc
        if ($preset !== '') {
            $normalized = MusicCatalogService::normalizeKey($preset);
            if (isset($presets[$normalized])) {
                $siteConfig->patchDraft(['music_preset' => $normalized]);
                $this->settings->setMany([
                    'music_preset' => $normalized,
                    'music_file' => '',
                    'music_title' => '',
                ]);
                Response::json([
                    'ok' => true,
                    'mode' => 'builtin',
                    'music_preset' => $normalized,
                    'title' => (string) $presets[$normalized],
                    'unpublished' => $siteConfig->hasUnpublishedChanges(),
                    'message' => 'Đã chọn nhạc nền: ' . $presets[$normalized],
                ]);
            }
        }

        Response::json(['ok' => false, 'error' => 'Vui lòng chọn bản nhạc hoặc tệp âm thanh hợp lệ.'], 422);
    }

    public function saveStoriesAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $decoded = json_decode($this->request->rawInput('stories_json'), true);
        if (!is_array($decoded)) {
            Response::json(['ok' => false, 'error' => 'Dữ liệu câu chuyện không hợp lệ.'], 422);
        }

        $clean = [];
        foreach (array_slice($decoded, 0, 6) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $entry = [
                'year' => SanitizerService::cleanText((string) ($item['year'] ?? ''), 20),
                'title' => SanitizerService::cleanText((string) ($item['title'] ?? ''), 100),
                'content' => SanitizerService::cleanText((string) ($item['content'] ?? ''), 500),
            ];
            if (!empty($item['file_key']) && (preg_match('/^[0-9a-f]{32}$/', (string) $item['file_key']) || \InvitationCard\Services\GoogleDriveService::isDriveKey((string) $item['file_key']))) {
                $entry['file_key'] = (string) $item['file_key'];
                $entry['ext'] = in_array((string) ($item['ext'] ?? 'jpg'), ['jpg', 'png', 'webp', 'gif'], true)
                    ? (string) $item['ext']
                    : 'jpg';
                $entry['x'] = max(0, min(100, (int) ($item['pos_x'] ?? $item['x'] ?? 50)));
                $entry['y'] = max(0, min(100, (int) ($item['pos_y'] ?? $item['y'] ?? 50)));
                $entry['pos_x'] = $entry['x'];
                $entry['pos_y'] = $entry['y'];
                $entry['zoom'] = max(1.0, min(3.0, round((float) ($item['zoom'] ?? 1.0), 2)));
            }
            $clean[] = $entry;
        }

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $siteConfig->patchDraft(['stories' => $clean]);

        Response::json(['ok' => true, 'count' => count($clean), 'unpublished' => $siteConfig->hasUnpublishedChanges()]);
    }

    public function saveEventsAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $decoded = json_decode($this->request->rawInput('events_json'), true);
        if (!is_array($decoded)) {
            Response::json(['ok' => false, 'error' => 'Dữ liệu địa điểm không hợp lệ.'], 422);
        }

        $clean = [];
        foreach (array_slice($decoded, 0, 8) as $idx => $ev) {
            if (!is_array($ev)) {
                continue;
            }
            $title = SanitizerService::cleanText((string) ($ev['title'] ?? ''), 100);
            if ($title === '') {
                continue;
            }
            $mapUrl = SanitizerService::cleanUrl((string) ($ev['map_url'] ?? ''));
            $coords = SanitizerService::extractMapCoords($mapUrl);
            if ($coords === '' && !empty($ev['coords']) && preg_match('/^-?\d{1,2}\.\d+,-?\d{1,3}\.\d+$/', trim((string) $ev['coords'])) === 1) {
                $coords = trim((string) $ev['coords']);
            }
            $clean[] = [
                'id' => 'su-kien-' . ($idx + 1),
                'title' => $title,
                'date' => SanitizerService::cleanText((string) ($ev['date'] ?? ''), 20),
                'time' => SanitizerService::cleanText((string) ($ev['time'] ?? ''), 10),
                'end_time' => SanitizerService::cleanText((string) ($ev['end_time'] ?? ''), 10),
                'venue' => SanitizerService::cleanText((string) ($ev['venue'] ?? ''), 120),
                'address' => SanitizerService::cleanText((string) ($ev['address'] ?? ''), 220),
                'map_url' => $mapUrl,
                'coords' => $coords,
                'dress_code' => SanitizerService::cleanText((string) ($ev['dress_code'] ?? ''), 120),
            ];
        }

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $siteConfig->patchDraft(['events' => $clean]);

        Response::json(['ok' => true, 'count' => count($clean), 'unpublished' => $siteConfig->hasUnpublishedChanges()]);
    }

    public function resolveMapAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $rawUrl = $this->request->rawInput('map_url');
        $resolved = MapResolverService::resolve($rawUrl);
        if (!$resolved['ok']) {
            Response::json($resolved, 422);
        }

        Response::json($resolved);
    }

    public function uploadAlbumPhotosAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $albumModel = new AlbumModel($this->app->db());
        $albums = $albumModel->listAll();
        $albumId = $albums === [] ? $albumModel->create('Album Ảnh Cưới', '', 'public', '', false) : (int) $albums[0]['id'];

        $files = $this->request->file('photos');
        if ($files === null || !isset($files['tmp_name'])) {
            Response::json(['ok' => false, 'error' => 'Vui lòng chọn ít nhất một tệp ảnh.'], 400);
        }

        $tmpList = is_array($files['tmp_name']) ? $files['tmp_name'] : [$files['tmp_name']];
        $nameList = is_array($files['name']) ? $files['name'] : [$files['name']];
        $errList = is_array($files['error']) ? $files['error'] : [$files['error']];

        $photoModel = new PhotoModel($this->app->db());
        $maxMb = (int) $this->app->config('app.upload_max_mb', 25);
        $added = [];

        foreach ($tmpList as $idx => $tmpPath) {
            if (($errList[$idx] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }
            $result = ImageService::processUpload((string) $tmpPath, $maxMb);
            if (!$result['ok']) {
                continue;
            }
            $photoId = $photoModel->create([
                'album_id' => $albumId,
                'file_key' => $result['file_key'],
                'ext' => $result['ext'],
                'orig_name' => (string) ($nameList[$idx] ?? ''),
                'width' => $result['width'],
                'height' => $result['height'],
                'size_bytes' => $result['size_bytes'],
                'caption' => '',
                'status' => 'approved',
                'source' => 'owner',
                'uploader_ip' => $this->request->ip(),
            ]);
            $added[] = [
                'id' => $photoId,
                'thumb_url' => ImageService::url($result['file_key'], 't', $result['ext']),
                'med_url' => ImageService::url($result['file_key'], 'm', $result['ext']),
            ];
        }

        if ($added === []) {
            Response::json(['ok' => false, 'error' => 'Không có tệp ảnh hợp lệ nào được tải lên.'], 400);
        }

        Response::json(['ok' => true, 'photos' => $added]);
    }

    public function deleteAlbumPhotoAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $id = (int) $this->request->input('photo_id', '0');
        $photoModel = new PhotoModel($this->app->db());
        $photo = $photoModel->find($id);
        if ($photo === null) {
            Response::json(['ok' => false, 'error' => 'Không tìm thấy ảnh.'], 404);
        }

        ImageService::removePhoto((string) $photo['file_key'], (string) $photo['ext']);
        $photoModel->delete($id);

        Response::json(['ok' => true, 'id' => $id]);
    }

    public function saveEvents(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $post = $this->request->allPost();
        $titles = (array) ($post['ev_title'] ?? []);
        $dates = (array) ($post['ev_date'] ?? []);
        $times = (array) ($post['ev_time'] ?? []);
        $endTimes = (array) ($post['ev_end_time'] ?? []);
        $venues = (array) ($post['ev_venue'] ?? []);
        $addresses = (array) ($post['ev_address'] ?? []);
        $maps = (array) ($post['ev_map'] ?? []);
        $dresses = (array) ($post['ev_dress'] ?? []);

        $events = [];
        foreach ($titles as $idx => $title) {
            $cleanTitle = SanitizerService::cleanText((string) $title, 100);
            if ($cleanTitle === '') {
                continue;
            }
            $mapUrl = SanitizerService::cleanUrl((string) ($maps[$idx] ?? ''));
            $events[] = [
                'id' => 'su-kien-' . ($idx + 1),
                'title' => $cleanTitle,
                'date' => SanitizerService::cleanText((string) ($dates[$idx] ?? ''), 20),
                'time' => SanitizerService::cleanText((string) ($times[$idx] ?? ''), 10),
                'end_time' => SanitizerService::cleanText((string) ($endTimes[$idx] ?? ''), 10),
                'venue' => SanitizerService::cleanText((string) ($venues[$idx] ?? ''), 120),
                'address' => SanitizerService::cleanText((string) ($addresses[$idx] ?? ''), 220),
                'map_url' => $mapUrl,
                'coords' => SanitizerService::extractMapCoords($mapUrl),
                'dress_code' => SanitizerService::cleanText((string) ($dresses[$idx] ?? ''), 120),
            ];
        }

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $siteConfig->patchDraft(['events' => $events]);
        $siteConfig->publish();

        $this->app->session()->flash('success', 'Đã lưu và xuất bản lịch trình sự kiện cưới.');
        Response::redirect('/admin/settings#su-kien');
    }

    public function saveStories(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $existing = (array) ($siteConfig->draft()['stories'] ?? []);
        $post = $this->request->allPost();
        $years = (array) ($post['st_year'] ?? []);
        $titles = (array) ($post['st_title'] ?? []);
        $contents = (array) ($post['st_content'] ?? []);

        $stories = [];
        foreach (array_slice($titles, 0, 6) as $idx => $title) {
            $cleanTitle = SanitizerService::cleanText((string) $title, 100);
            $cleanContent = SanitizerService::cleanText((string) ($contents[$idx] ?? ''), 400);
            if ($cleanTitle === '' && $cleanContent === '') {
                continue;
            }
            $entry = [
                'year' => SanitizerService::cleanText((string) ($years[$idx] ?? ''), 20),
                'title' => $cleanTitle,
                'content' => $cleanContent,
            ];
            if (!empty($existing[$idx]['file_key'])) {
                $entry['file_key'] = (string) $existing[$idx]['file_key'];
                $entry['ext'] = (string) ($existing[$idx]['ext'] ?? 'jpg');
                $entry['x'] = (int) ($existing[$idx]['x'] ?? 50);
                $entry['y'] = (int) ($existing[$idx]['y'] ?? 50);
                $entry['zoom'] = (float) ($existing[$idx]['zoom'] ?? 1.0);
            }
            $stories[] = $entry;
        }

        $siteConfig->patchDraft(['stories' => $stories]);
        $siteConfig->publish();

        $this->app->session()->flash('success', 'Đã cập nhật và xuất bản câu chuyện tình yêu.');
        Response::redirect('/admin/settings#cau-chuyen');
    }
}
