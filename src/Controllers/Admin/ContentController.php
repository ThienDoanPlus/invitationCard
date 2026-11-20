<?php

declare(strict_types=1);

namespace InvitationCard\Controllers\Admin;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;

/**
 * Xử lý chỉnh sửa nội dung trực tiếp trên trang cưới, chuyển giao diện và xuất bản.
 */
final class ContentController extends Controller
{
    private const INLINE_FIELDS = [
        'groom_name', 'bride_name', 'groom_parents', 'bride_parents',
        'groom_bio', 'bride_bio', 'hero_subtitle', 'opening_quote',
        'closing_note', 'gift_title', 'gift_note',
    ];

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
            $stories[] = [
                'year' => mb_substr(trim((string) ($years[$idx] ?? '')), 0, 20),
                'title' => $cleanTitle,
                'content' => $cleanContent,
            ];
        }

        $this->settings->set('stories_json', json_encode($stories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
        $this->app->session()->flash('success', 'Đã cập nhật câu chuyện tình yêu.');
        Response::redirect('/admin/settings#cau-chuyen');
    }
}
