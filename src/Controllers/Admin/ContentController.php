<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\AlbumModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Services\ImageService;

/**
 * Xử lý chỉnh sửa trực quan trên trang cưới: nội dung, ảnh trang trí, căn chỉnh ảnh, câu chuyện, địa điểm và album.
 */
final class ContentController extends Controller
{
    private const INLINE_FIELDS = [
        'groom_name', 'bride_name', 'groom_parents', 'bride_parents',
        'groom_bio', 'bride_bio', 'hero_subtitle', 'opening_quote',
        'closing_note', 'gift_title', 'gift_note', 'wedding_date', 'wedding_time',
    ];

    private const ALLOWED_SLOTS = ['hero', 'groom', 'bride', 'event', 'quote'];

    private const ALLOWED_EFFECTS = ['none', 'petals', 'lotus', 'lanterns', 'gold', 'snow', 'stars', 'leaves', 'bubbles'];

    public function inlineSave(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $field = $this->request->input('field');
        if (!in_array($field, self::INLINE_FIELDS, true)) {
            Response::json(['ok' => false, 'error' => 'Trường nội dung không hợp lệ.'], 422);
        }

        $value = mb_substr($this->request->input('value'), 0, 600);
        $this->settings->set($field, $value);

        Response::json(['ok' => true, 'field' => $field, 'value' => $value]);
    }

    public function updateAppearance(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $updates = [];
        $themes = $this->app->config('themes', []);
        $cardStyles = $this->app->config('card_styles', []);

        $theme = $this->request->input('theme');
        if ($theme !== '' && isset($themes[$theme])) {
            $updates['theme'] = $theme;
        }

        $cardStyle = $this->request->input('card_style');
        if ($cardStyle !== '' && isset($cardStyles[$cardStyle])) {
            $updates['card_style'] = $cardStyle;
        }

        $effect = $this->request->input('effect');
        if ($effect !== '' && in_array($effect, self::ALLOWED_EFFECTS, true)) {
            $updates['effect'] = $effect;
        }

        $storyEnabled = $this->request->input('story_enabled');
        if (in_array($storyEnabled, ['0', '1'], true)) {
            $updates['story_enabled'] = $storyEnabled;
        }

        $published = $this->request->input('is_published');
        if (in_array($published, ['0', '1'], true)) {
            $updates['is_published'] = $published;
        }

        if ($updates !== []) {
            $this->settings->setMany($updates);
        }

        if ($this->request->isAjax()) {
            Response::json(['ok' => true, 'updated' => $updates]);
        }

        $this->app->session()->flash('success', 'Đã cập nhật giao diện và trạng thái hiển thị.');
        Response::redirect('/admin');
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

        $file = $this->request->file('photo');
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Response::json(['ok' => false, 'error' => 'Vui lòng chọn tệp ảnh hợp lệ.'], 422);
        }

        $maxMb = (int) $this->app->config('app.upload_max_mb', 25);
        $processed = ImageService::processUpload((string) $file['tmp_name'], $maxMb);
        if (!$processed['ok']) {
            Response::json(['ok' => false, 'error' => $processed['error']], 422);
        }

        $url = ImageService::url($processed['file_key'], 'm', $processed['ext']);

        if ($isStorySlot) {
            $idx = (int) $storyMatch[1];
            $stories = $this->settings->stories();
            if (!isset($stories[$idx])) {
                ImageService::removePhoto($processed['file_key'], $processed['ext']);
                Response::json(['ok' => false, 'error' => 'Cột mốc câu chuyện không tồn tại.'], 404);
            }
            if (!empty($stories[$idx]['file_key'])) {
                ImageService::removePhoto((string) $stories[$idx]['file_key'], (string) ($stories[$idx]['ext'] ?? 'jpg'));
            }
            $stories[$idx]['file_key'] = $processed['file_key'];
            $stories[$idx]['ext'] = $processed['ext'];
            $stories[$idx]['pos_x'] = 50;
            $stories[$idx]['pos_y'] = 50;
            $this->settings->set('stories_json', json_encode($stories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
        } else {
            $slots = $this->slotImages();
            if (!empty($slots[$slot]['file_key'])) {
                ImageService::removePhoto((string) $slots[$slot]['file_key'], (string) ($slots[$slot]['ext'] ?? 'jpg'));
            }
            $slots[$slot] = [
                'file_key' => $processed['file_key'],
                'ext' => $processed['ext'],
                'pos_x' => 50,
                'pos_y' => 50,
            ];
            $this->settings->set('slot_images_json', json_encode($slots, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}');
        }

        Response::json([
            'ok' => true,
            'slot' => $slot,
            'url' => $url,
            'file_key' => $processed['file_key'],
            'ext' => $processed['ext'],
        ]);
    }

    public function saveSlotPosition(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $slot = $this->request->input('slot');
        $posX = max(0, min(100, (int) round((float) $this->request->input('pos_x', '50'))));
        $posY = max(0, min(100, (int) round((float) $this->request->input('pos_y', '50'))));

        if (preg_match('/^story:(\d+)$/', $slot, $m) === 1) {
            $idx = (int) $m[1];
            $stories = $this->settings->stories();
            if (!isset($stories[$idx])) {
                Response::json(['ok' => false, 'error' => 'Cột mốc không tồn tại.'], 404);
            }
            $stories[$idx]['pos_x'] = $posX;
            $stories[$idx]['pos_y'] = $posY;
            $this->settings->set('stories_json', json_encode($stories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
            Response::json(['ok' => true, 'pos_x' => $posX, 'pos_y' => $posY]);
        }

        if (!in_array($slot, self::ALLOWED_SLOTS, true)) {
            Response::json(['ok' => false, 'error' => 'Vị trí ảnh không hợp lệ.'], 422);
        }

        $slots = $this->slotImages();
        if (!isset($slots[$slot])) {
            Response::json(['ok' => false, 'error' => 'Chưa có ảnh tại vị trí này.'], 404);
        }
        $slots[$slot]['pos_x'] = $posX;
        $slots[$slot]['pos_y'] = $posY;
        $this->settings->set('slot_images_json', json_encode($slots, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}');

        Response::json(['ok' => true, 'pos_x' => $posX, 'pos_y' => $posY]);
    }

    public function saveStoriesAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $raw = $this->request->rawInput('stories_json');
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            Response::json(['ok' => false, 'error' => 'Dữ liệu câu chuyện không hợp lệ.'], 422);
        }

        $clean = [];
        foreach (array_slice($decoded, 0, 12) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $entry = [
                'year' => mb_substr(trim((string) ($item['year'] ?? '')), 0, 20),
                'title' => mb_substr(trim((string) ($item['title'] ?? '')), 0, 100),
                'content' => mb_substr(trim((string) ($item['content'] ?? '')), 0, 500),
            ];
            if (!empty($item['file_key']) && preg_match('/^[0-9a-f]{32}$/', (string) $item['file_key'])) {
                $entry['file_key'] = (string) $item['file_key'];
                $entry['ext'] = in_array((string) ($item['ext'] ?? 'jpg'), ['jpg', 'png', 'webp', 'gif'], true)
                    ? (string) $item['ext']
                    : 'jpg';
                $entry['pos_x'] = max(0, min(100, (int) ($item['pos_x'] ?? 50)));
                $entry['pos_y'] = max(0, min(100, (int) ($item['pos_y'] ?? 50)));
            }
            $clean[] = $entry;
        }

        $this->settings->set('stories_json', json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
        Response::json(['ok' => true, 'count' => count($clean)]);
    }

    public function saveEventsAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $raw = $this->request->rawInput('events_json');
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            Response::json(['ok' => false, 'error' => 'Dữ liệu địa điểm không hợp lệ.'], 422);
        }

        $clean = [];
        foreach (array_slice($decoded, 0, 8) as $idx => $ev) {
            if (!is_array($ev)) {
                continue;
            }
            $title = mb_substr(trim((string) ($ev['title'] ?? '')), 0, 100);
            if ($title === '') {
                continue;
            }
            $mapUrl = trim((string) ($ev['map_url'] ?? ''));
            if ($mapUrl !== '' && !preg_match('#^https?://#i', $mapUrl)) {
                $mapUrl = 'https://' . $mapUrl;
            }
            $clean[] = [
                'id' => 'su-kien-' . ($idx + 1),
                'title' => $title,
                'date' => trim((string) ($ev['date'] ?? '')),
                'time' => trim((string) ($ev['time'] ?? '')),
                'end_time' => trim((string) ($ev['end_time'] ?? '')),
                'venue' => mb_substr(trim((string) ($ev['venue'] ?? '')), 0, 120),
                'address' => mb_substr(trim((string) ($ev['address'] ?? '')), 0, 220),
                'map_url' => $mapUrl,
                'dress_code' => mb_substr(trim((string) ($ev['dress_code'] ?? '')), 0, 120),
            ];
        }

        $this->settings->set('events_json', json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
        Response::json(['ok' => true, 'count' => count($clean)]);
    }

    public function uploadAlbumPhotosAjax(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $albumModel = new AlbumModel($this->app->db());
        $albums = $albumModel->listAll();
        if ($albums === []) {
            $albumId = $albumModel->create('Album Ảnh Cưới', '', 'public', '', false);
        } else {
            $albumId = (int) $albums[0]['id'];
        }

        $files = $this->request->file('photos');
        if ($files === null || !isset($files['tmp_name'])) {
            Response::json(['ok' => false, 'error' => 'Vui lòng chọn ít nhất một tệp ảnh.'], 422);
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
            Response::json(['ok' => false, 'error' => 'Không có tệp ảnh hợp lệ nào được tải lên.'], 422);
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
            $cleanTitle = mb_substr(trim((string) $title), 0, 100);
            if ($cleanTitle === '') {
                continue;
            }
            $mapUrl = trim((string) ($maps[$idx] ?? ''));
            if ($mapUrl !== '' && !preg_match('#^https?://#i', $mapUrl)) {
                $mapUrl = 'https://' . $mapUrl;
            }
            $events[] = [
                'id' => 'su-kien-' . ($idx + 1),
                'title' => $cleanTitle,
                'date' => trim((string) ($dates[$idx] ?? '')),
                'time' => trim((string) ($times[$idx] ?? '')),
                'end_time' => trim((string) ($endTimes[$idx] ?? '')),
                'venue' => mb_substr(trim((string) ($venues[$idx] ?? '')), 0, 120),
                'address' => mb_substr(trim((string) ($addresses[$idx] ?? '')), 0, 220),
                'map_url' => $mapUrl,
                'dress_code' => mb_substr(trim((string) ($dresses[$idx] ?? '')), 0, 120),
            ];
        }

        $this->settings->set('events_json', json_encode($events, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
        $this->app->session()->flash('success', 'Đã lưu lịch trình sự kiện cưới.');
        Response::redirect('/admin/settings#su-kien');
    }

    public function saveStories(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $existing = $this->settings->stories();
        $post = $this->request->allPost();
        $years = (array) ($post['st_year'] ?? []);
        $titles = (array) ($post['st_title'] ?? []);
        $contents = (array) ($post['st_content'] ?? []);

        $stories = [];
        foreach ($titles as $idx => $title) {
            $cleanTitle = mb_substr(trim((string) $title), 0, 100);
            $cleanContent = mb_substr(trim((string) ($contents[$idx] ?? '')), 0, 400);
            if ($cleanTitle === '' && $cleanContent === '') {
                continue;
            }
            $entry = [
                'year' => mb_substr(trim((string) ($years[$idx] ?? '')), 0, 20),
                'title' => $cleanTitle,
                'content' => $cleanContent,
            ];
            if (!empty($existing[$idx]['file_key'])) {
                $entry['file_key'] = (string) $existing[$idx]['file_key'];
                $entry['ext'] = (string) ($existing[$idx]['ext'] ?? 'jpg');
                $entry['pos_x'] = (int) ($existing[$idx]['pos_x'] ?? 50);
                $entry['pos_y'] = (int) ($existing[$idx]['pos_y'] ?? 50);
            }
            $stories[] = $entry;
        }

        $this->settings->set('stories_json', json_encode($stories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
        $this->app->session()->flash('success', 'Đã cập nhật câu chuyện tình yêu.');
        Response::redirect('/admin/settings#cau-chuyen');
    }

    /** @return array<string, array<string, mixed>> */
    private function slotImages(): array
    {
        $decoded = json_decode($this->settings->get('slot_images_json', '{}'), true);

        return is_array($decoded) ? $decoded : [];
    }
}
