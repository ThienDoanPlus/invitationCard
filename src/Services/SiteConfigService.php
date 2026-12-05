<?php

declare(strict_types=1);

namespace InvitationCard\Services;

use InvitationCard\Core\Database;
use InvitationCard\Models\SettingModel;

/**
 * Quản lý tách biệt Dữ liệu - Giao diện (Data-Theme Separation) và Nháp - Xuất bản (Draft-Publish Separation).
 */
final class SiteConfigService
{
    public const STANDARD_BLOCKS = [
        'hero' => 'Ảnh bìa & Đếm ngược',
        'couple' => 'Cô dâu, Chú rể & Gia đình hai họ',
        'story' => 'Chuyện tình yêu',
        'events' => 'Lễ cưới & Địa điểm',
        'gallery' => 'Album ảnh cưới',
        'rsvp_wishes' => 'Xác nhận tham dự & Sổ lời chúc',
        'guest_photos' => 'Ảnh kỷ niệm từ khách mời',
        'gift' => 'Hộp mừng cưới VietQR',
    ];

    private SettingModel $settings;
    private Database $db;

    public function __construct(Database $db, SettingModel $settings)
    {
        $this->db = $db;
        $this->settings = $settings;
    }

    /** @return array<string, mixed> */
    public function draft(): array
    {
        $raw = $this->settings->get('draft_content');
        $decoded = $raw !== '' ? json_decode($raw, true) : null;
        if (!is_array($decoded)) {
            $decoded = $this->buildSnapshotFromLegacySettings();
            $this->saveDraft($decoded);
        }

        return $this->normalizeContent($decoded);
    }

    /** @return array<string, mixed> */
    public function published(): array
    {
        $raw = $this->settings->get('published_content');
        $decoded = $raw !== '' ? json_decode($raw, true) : null;
        if (!is_array($decoded)) {
            $draft = $this->draft();
            if ($this->settings->get('is_published', '1') === '1') {
                $this->settings->set('published_content', json_encode($draft, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}');
                return $draft;
            }
            return $draft;
        }

        return $this->normalizeContent($decoded);
    }

    /** @param array<string, mixed> $content */
    public function saveDraft(array $content): void
    {
        $normalized = $this->normalizeContent($content);
        $this->settings->set('draft_content', json_encode($normalized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}');
    }

    /** @param array<string, mixed> $patch */
    public function patchDraft(array $patch): array
    {
        $draft = $this->draft();
        foreach ($patch as $key => $val) {
            $draft[$key] = $val;
        }
        $this->saveDraft($draft);

        return $this->draft();
    }

    /**
     * Xuất bản toàn bộ bản nháp sang bản công khai (published_content) và đồng bộ cài đặt hiển thị.
     *
     * @return array<string, mixed>
     */
    public function publish(): array
    {
        $draft = $this->draft();
        $json = json_encode($draft, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';

        $this->settings->setMany([
            'draft_content' => $json,
            'published_content' => $json,
            'is_published' => '1',
            'published_at' => date('Y-m-d H:i:s'),
            'groom_name' => (string) $draft['groom_name'],
            'bride_name' => (string) $draft['bride_name'],
            'wedding_date' => (string) $draft['wedding_date'],
            'wedding_time' => (string) $draft['wedding_time'],
            'theme' => (string) $draft['theme'],
            'card_style' => (string) $draft['card_style'],
            'effect' => (string) $draft['effect'],
            'events_json' => json_encode($draft['events'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]',
            'stories_json' => json_encode($draft['stories'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]',
            'slot_images_json' => json_encode($draft['slot_images'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
        ]);

        return $draft;
    }

    public function hasUnpublishedChanges(): bool
    {
        $pubRaw = $this->settings->get('published_content');
        if ($pubRaw === '') {
            return true;
        }
        $draftJson = json_encode($this->draft(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $pubJson = json_encode($this->published(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return $draftJson !== $pubJson;
    }

    /**
     * Khởi tạo bản nháp từ Wizard 3 trường bắt buộc (FR-01) kèm tính ngày Âm lịch tự động.
     *
     * @return array{ok: bool, error?: string, draft?: array<string, mixed>}
     */
    public function runOnboardingWizard(string $groomName, string $brideName, string $weddingDate): array
    {
        $groom = SanitizerService::cleanText($groomName, 80);
        $bride = SanitizerService::cleanText($brideName, 80);
        $date = trim($weddingDate);

        if ($groom === '' || $bride === '') {
            return ['ok' => false, 'error' => 'Vui lòng nhập đầy đủ tên Chú rể và tên Cô dâu.'];
        }
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m) || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return ['ok' => false, 'error' => 'Ngày cưới Dương lịch không hợp lệ (định dạng YYYY-MM-DD).'];
        }

        $lunar = LunarCalendar::fromSolarString($date);
        $draft = $this->draft();
        $draft['groom_name'] = $groom;
        $draft['bride_name'] = $bride;
        $draft['wedding_date'] = $date;
        $draft['wedding_lunar'] = $lunar ? $lunar['formatted'] : '';
        $draft['blocks']['gift'] = false;

        foreach ($draft['events'] as &$ev) {
            $ev['date'] = $date;
        }
        unset($ev);

        $this->saveDraft($draft);
        $this->settings->setMany([
            'onboarding_done' => '1',
            'groom_name' => $groom,
            'bride_name' => $bride,
            'wedding_date' => $date,
        ]);

        return ['ok' => true, 'draft' => $this->draft()];
    }

    /**
     * Tính trạng thái Checklist 7 bước khởi tạo trang cưới (FR-01 / BR-01.2).
     *
     * @return array{completed: int, total: int, steps: array<int, array{key: string, label: string, done: bool, target: string}>}
     */
    public function onboardingChecklist(): array
    {
        $draft = $this->draft();
        $photoCount = (int) $this->db->fetchColumn("SELECT COUNT(*) FROM photos WHERE source = 'owner'");
        $inviteCount = (int) $this->db->fetchColumn("SELECT COUNT(*) FROM invites WHERE source = 'invite'");

        $hasNamedCouple = trim((string) $draft['groom_name']) !== '' && trim((string) $draft['bride_name']) !== '';
        $hasValidDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $draft['wedding_date']) === 1;
        $hasHeroImage = !empty($draft['slot_images']['hero']['file_key']);

        $hasLocation = false;
        foreach ((array) $draft['events'] as $ev) {
            if (!empty($ev['venue']) && !empty($ev['address'])) {
                $hasLocation = true;
                break;
            }
        }

        $isPublished = $this->settings->get('is_published', '0') === '1'
            && $this->settings->get('published_content', '') !== '';

        $steps = [
            ['key' => 'couple', 'label' => 'Tên cặp đôi', 'done' => $hasNamedCouple, 'target' => '#cap-doi'],
            ['key' => 'date', 'label' => 'Ngày cưới', 'done' => $hasValidDate, 'target' => '/admin/settings'],
            ['key' => 'hero', 'label' => 'Ảnh bìa', 'done' => $hasHeroImage, 'target' => '#dau-trang'],
            ['key' => 'location', 'label' => 'Địa điểm & Bản đồ', 'done' => $hasLocation, 'target' => '#lich-trinh'],
            ['key' => 'album', 'label' => 'Album ảnh', 'done' => $photoCount > 0, 'target' => '#album'],
            ['key' => 'guest', 'label' => 'Khách mời đầu tiên', 'done' => $inviteCount > 0, 'target' => '/admin/guests'],
            ['key' => 'publish', 'label' => 'Xuất bản', 'done' => $isPublished, 'target' => '#editor-publish-toggle'],
        ];

        $done = 0;
        foreach ($steps as $s) {
            if ($s['done']) {
                $done++;
            }
        }

        return [
            'completed' => $done,
            'total' => count($steps),
            'steps' => $steps,
        ];
    }

    /** @return array<string, mixed> */
    private function buildSnapshotFromLegacySettings(): array
    {
        $s = $this->settings->all();
        $events = $this->settings->events();
        $stories = $this->settings->stories();
        $slots = json_decode((string) ($s['slot_images_json'] ?? '{}'), true);
        $lunar = LunarCalendar::fromSolarString((string) ($s['wedding_date'] ?? '2026-12-20'));

        return [
            'groom_name' => $s['groom_name'] ?? 'Nguyễn Tuấn Kiệt',
            'bride_name' => $s['bride_name'] ?? 'Nguyễn Thị Thanh Thúy',
            'groom_parents' => $s['groom_parents'] ?? '',
            'bride_parents' => $s['bride_parents'] ?? '',
            'groom_bio' => $s['groom_bio'] ?? '',
            'bride_bio' => $s['bride_bio'] ?? '',
            'wedding_date' => $s['wedding_date'] ?? '2026-12-20',
            'wedding_time' => $s['wedding_time'] ?? '11:00',
            'wedding_lunar' => $lunar ? $lunar['formatted'] : '',
            'hero_subtitle' => $s['hero_subtitle'] ?? '',
            'opening_quote' => $s['opening_quote'] ?? '',
            'closing_note' => $s['closing_note'] ?? '',
            'theme' => $s['theme'] ?? 'hoang-kim',
            'card_style' => $s['card_style'] ?? 'wax-seal',
            'card_text_color' => $s['card_text_color'] ?? '#2A241B',
            'card_font_size' => (int) ($s['card_font_size'] ?? 18),
            'effect' => $s['effect'] ?? 'gold',
            'music_preset' => $s['music_preset'] ?? 'piano-canon',
            'gift_title' => $s['gift_title'] ?? 'Hộp Mừng Cưới',
            'gift_note' => $s['gift_note'] ?? '',
            'blocks' => [
                'hero' => true,
                'couple' => true,
                'story' => ($s['story_enabled'] ?? '1') === '1',
                'events' => true,
                'gallery' => true,
                'rsvp_wishes' => ($s['rsvp_enabled'] ?? '1') === '1' || ($s['wishes_enabled'] ?? '1') === '1',
                'guest_photos' => ($s['guest_upload_enabled'] ?? '1') === '1',
                'gift' => ($s['gift_enabled'] ?? '1') === '1',
            ],
            'events' => $events,
            'stories' => array_slice($stories, 0, 6),
            'slot_images' => is_array($slots) ? $slots : [],
        ];
    }

    /**
     * @param array<string, mixed> $content
     * @return array<string, mixed>
     */
    private function normalizeContent(array $content): array
    {
        $blocks = is_array($content['blocks'] ?? null) ? $content['blocks'] : [];
        $normalizedBlocks = [];
        foreach (array_keys(self::STANDARD_BLOCKS) as $bKey) {
            $normalizedBlocks[$bKey] = array_key_exists($bKey, $blocks) ? (bool) $blocks[$bKey] : true;
        }
        $content['blocks'] = $normalizedBlocks;

        $slots = is_array($content['slot_images'] ?? null) ? $content['slot_images'] : [];
        foreach ($slots as $slotKey => $meta) {
            if (!is_array($meta)) {
                unset($slots[$slotKey]);
                continue;
            }
            $x = isset($meta['x']) ? (int) $meta['x'] : (int) ($meta['pos_x'] ?? 50);
            $y = isset($meta['y']) ? (int) $meta['y'] : (int) ($meta['pos_y'] ?? 50);
            $zoom = isset($meta['zoom']) ? (float) $meta['zoom'] : 1.0;
            $slots[$slotKey]['x'] = max(0, min(100, $x));
            $slots[$slotKey]['y'] = max(0, min(100, $y));
            $slots[$slotKey]['pos_x'] = $slots[$slotKey]['x'];
            $slots[$slotKey]['pos_y'] = $slots[$slotKey]['y'];
            $slots[$slotKey]['zoom'] = max(1.0, min(3.0, round($zoom, 2)));
        }
        $content['slot_images'] = $slots;

        $content['stories'] = array_slice(is_array($content['stories'] ?? null) ? $content['stories'] : [], 0, 6);
        $content['events'] = is_array($content['events'] ?? null) ? $content['events'] : [];
        $content['card_text_color'] = SanitizerService::cleanColor((string) ($content['card_text_color'] ?? '#2A241B'));
        $rawCustomColor = trim((string) ($content['custom_text_color'] ?? ''));
        $content['custom_text_color'] = $rawCustomColor !== '' ? SanitizerService::cleanColor($rawCustomColor) : '';
        $content['card_font_size'] = max(14, min(32, (int) ($content['card_font_size'] ?? 18)));

        return $content;
    }
}
