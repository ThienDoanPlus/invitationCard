<?php

declare(strict_types=1);

namespace InvitationCard\Controllers;

use InvitationCard\Core\Controller;
use InvitationCard\Core\Response;
use InvitationCard\Models\AlbumModel;
use InvitationCard\Models\ChecklistModel;
use InvitationCard\Models\GuestPhotoModel;
use InvitationCard\Models\InviteModel;
use InvitationCard\Models\PhotoModel;
use InvitationCard\Models\WishModel;
use InvitationCard\Services\IcsGenerator;
use InvitationCard\Services\ImageService;
use InvitationCard\Services\Localization;
use InvitationCard\Services\LunarCalendar;
use InvitationCard\Services\MusicCatalogService;
use InvitationCard\Services\RateLimiter;
use InvitationCard\Services\SiteConfigService;
use InvitationCard\Services\VietQrService;

/**
 * Điều khiển các trang công khai: trang cưới (tách bản nháp/xuất bản), thiệp cá nhân hóa, album, lịch và media.
 */
final class HomeController extends Controller
{
    public function index(): void
    {
        $this->renderWeddingPage(null);
    }

    /** @param array<string, string> $params */
    public function invite(array $params): void
    {
        $slug = trim((string) ($params['slug'] ?? ''));
        if ($slug === '') {
            $this->renderWeddingPage(null);
            return;
        }

        $inviteModel = new InviteModel($this->app->db());
        $invite = $inviteModel->findBySlug($slug);
        if ($invite === null) {
            $redirected = $inviteModel->findByOldSlug($slug);
            if ($redirected !== null && !empty($redirected['slug'])) {
                Response::redirect($this->tenantUrl('moi/' . rawurlencode((string) $redirected['slug'])), 301);
            }
            // BR-03.2: Slug không tồn tại sẽ tự động fallback về lời chào chung thay vì báo lỗi 404.
            $this->renderWeddingPage(null);
            return;
        }

        if (!$this->isCurrentTenantOwner()) {
            $inviteModel->markOpened((int) $invite['id']);
        }

        $this->renderWeddingPage($invite);
    }

    public function unlockSite(): void
    {
        $this->requireCsrf();
        $limiter = new RateLimiter($this->app->db());
        $ip = $this->request->ip();
        $fallbackHome = $this->app->publicHomePath();

        if (!$limiter->allowed('site_unlock', $ip)) {
            $this->app->session()->flash('error', 'Bạn đã thử quá nhiều lần. Vui lòng đợi 15 phút.');
            Response::redirect($fallbackHome);
        }

        $password = $this->request->rawInput('password');
        $hash = $this->settings->get('site_password_hash');
        if ($hash !== '' && password_verify($password, $hash)) {
            $limiter->clear('site_unlock', $ip);
            $this->app->session()->set($this->tenantSessionKey('site_unlocked'), true);
            $next = $this->request->input('next', $fallbackHome);
            if (!str_starts_with($next, '/') || str_starts_with($next, '//')) {
                $next = $fallbackHome;
            }
            Response::redirect($next);
        }

        $limiter->hit('site_unlock', $ip);
        $this->app->session()->flash('error', 'Mật khẩu truy cập trang chưa chính xác.');
        Response::redirect($fallbackHome);
    }

    /** @param array<string, string> $params */
    public function album(array $params): void
    {
        $this->guardSiteLock();
        $slug = (string) ($params['slug'] ?? '');
        $albumModel = new AlbumModel($this->app->db());
        $album = $albumModel->findBySlug($slug);
        $isOwner = $this->isCurrentTenantOwner();
        if ($album === null || ($album['visibility'] === 'hidden' && !$isOwner)) {
            Response::notFound();
        }

        $albumPath = $this->tenantUrl('album/' . rawurlencode($slug));
        if (!$this->isAlbumUnlocked($album)) {
            $this->view('public/locked', [
                'title' => 'Album được bảo vệ mật khẩu',
                'actionUrl' => $albumPath . '/unlock',
                'heading' => 'Album: ' . (string) $album['title'],
                'subtitle' => 'Vui lòng nhập mật khẩu để xem hình ảnh trong album này.',
                'next' => $albumPath,
            ], 'bare');
        }

        $photoModel = new PhotoModel($this->app->db());
        $photos = $photoModel->byAlbum((int) $album['id'], !$isOwner);

        $this->view('public/album', [
            'title' => (string) $album['title'],
            'album' => $album,
            'photos' => $photos,
            'theme' => $this->activeTheme($this->settings->get('theme', 'hoang-kim')),
        ], 'public');
    }

    /** @param array<string, string> $params */
    public function unlockAlbum(array $params): void
    {
        $this->requireCsrf();
        $slug = (string) ($params['slug'] ?? '');
        $albumModel = new AlbumModel($this->app->db());
        $album = $albumModel->findBySlug($slug);
        if ($album === null) {
            Response::notFound();
        }

        $albumPath = $this->tenantUrl('album/' . rawurlencode($slug));
        $limiter = new RateLimiter($this->app->db());
        $ip = $this->request->ip();
        if (!$limiter->allowed('album_unlock', $ip)) {
            $this->app->session()->flash('error', 'Bạn đã thử quá nhiều lần. Vui lòng thử lại sau.');
            Response::redirect($albumPath);
        }

        $password = $this->request->rawInput('password');
        if (!empty($album['password_hash']) && password_verify($password, (string) $album['password_hash'])) {
            $limiter->clear('album_unlock', $ip);
            $sessionKey = $this->tenantSessionKey('unlocked_albums');
            $unlocked = (array) $this->app->session()->get($sessionKey, []);
            $unlocked[] = (int) $album['id'];
            $this->app->session()->set($sessionKey, array_values(array_unique($unlocked)));
            Response::redirect($albumPath);
        }

        $limiter->hit('album_unlock', $ip);
        $this->app->session()->flash('error', 'Mật khẩu album chưa chính xác.');
        Response::redirect($albumPath);
    }

    /** @param array<string, string> $params */
    public function downloadAlbumZip(array $params): void
    {
        $this->guardSiteLock();
        $isOwner = $this->isCurrentTenantOwner();
        if ($this->settings->get('album_download_enabled', '1') !== '1' && !$isOwner) {
            Response::notFound();
        }
        if (!class_exists(\ZipArchive::class)) {
            $this->app->session()->flash('error', 'Máy chủ chưa kích hoạt tiện ích nén ZIP.');
            Response::redirect($this->tenantUrl('album/' . rawurlencode((string) ($params['slug'] ?? ''))));
        }

        $albumModel = new AlbumModel($this->app->db());
        $album = $albumModel->findBySlug((string) ($params['slug'] ?? ''));
        if ($album === null || !$this->isAlbumUnlocked($album)) {
            Response::notFound();
        }

        $photoModel = new PhotoModel($this->app->db());
        $photos = $photoModel->byAlbum((int) $album['id'], true);
        if ($photos === []) {
            $this->app->session()->flash('error', 'Album hiện chưa có ảnh để tải xuống.');
            Response::redirect($this->tenantUrl('album/' . rawurlencode((string) $album['slug'])));
        }

        $tmpZip = tempnam(sys_get_temp_dir(), 'ic_zip_');
        if ($tmpZip === false) {
            Response::notFound();
        }

        $zip = new \ZipArchive();
        if ($zip->open($tmpZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpZip);
            Response::notFound();
        }

        foreach ($photos as $idx => $photo) {
            $key = (string) $photo['file_key'];
            $ext = (string) $photo['ext'];
            if (\InvitationCard\Services\GoogleDriveService::isDriveKey($key)) {
                $remoteUrl = \InvitationCard\Services\GoogleDriveService::imageUrl($key, 'm');
                $bin = @file_get_contents($remoteUrl);
                if (is_string($bin) && $bin !== '') {
                    $driveId = \InvitationCard\Services\GoogleDriveService::extractDriveId($key);
                    $zip->addFromString(sprintf('%03d_%s.jpg', $idx + 1, substr($driveId, 0, 16)), $bin);
                }
                continue;
            }
            $path = $this->app->basePath('storage/uploads/photos/' . substr($key, 0, 2) . '/' . $key . '_o.' . $ext);
            if (is_file($path)) {
                $zip->addFile($path, sprintf('%03d_%s.%s', $idx + 1, $key, $ext));
            }
        }
        $zip->close();

        $content = (string) file_get_contents($tmpZip);
        @unlink($tmpZip);
        Response::downloadContent($content, 'album-' . (string) $album['slug'] . '.zip', 'application/zip');
    }

    /** @param array<string, string> $params */
    public function calendar(array $params): void
    {
        $eventId = (string) ($params['id'] ?? '');
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);
        $published = $siteConfig->published();
        $events = (array) ($published['events'] ?? $this->settings->events());
        $target = null;
        foreach ($events as $ev) {
            if (($ev['id'] ?? '') === $eventId) {
                $target = $ev;
                break;
            }
        }
        if ($target === null) {
            Response::notFound();
        }

        $couple = (string) ($published['groom_name'] ?? '') . ' & ' . (string) ($published['bride_name'] ?? '');
        $ics = IcsGenerator::buildEvent(
            $eventId,
            (string) ($target['title'] ?? 'Lễ cưới') . ' - ' . $couple,
            (string) ($target['date'] ?? ($published['wedding_date'] ?? '')),
            (string) ($target['time'] ?? '09:00'),
            (string) ($target['end_time'] ?? '13:00'),
            trim((string) ($target['venue'] ?? '') . ', ' . (string) ($target['address'] ?? ''), ', '),
            'Trân trọng kính mời tham dự lễ cưới của ' . $couple
        );

        Response::downloadContent($ics, 'lich-cuoi-' . $eventId . '.ics', 'text/calendar; charset=utf-8');
    }

    public function vietqrPayload(): void
    {
        $side = $this->request->query('side', 'groom');
        $amount = max(0, min(500_000_000, (int) $this->request->query('amount', '0')));
        $note = $this->request->query('note', '');

        $prefix = $side === 'bride' ? 'gift_bride_' : 'gift_groom_';
        $bin = $this->settings->get($prefix . 'bank_bin');
        $account = $this->settings->get($prefix . 'account');
        if ($bin === '' || $account === '') {
            Response::json(['ok' => false, 'error' => 'Tài khoản chưa được cấu hình.'], 404);
        }

        $payload = VietQrService::buildPayload($bin, $account, $amount, $note);
        Response::json([
            'ok' => $payload !== '',
            'payload' => $payload,
            'amount' => $amount,
            'note' => VietQrService::sanitizeNote($note),
        ]);
    }

    /** @param array<string, string> $params */
    public function serveMedia(array $params): void
    {
        $type = (string) ($params['type'] ?? '');
        $sub = (string) ($params['sub'] ?? '');
        $file = (string) ($params['file'] ?? '');

        if ($type === 'photos' || $type === 'guest_photos') {
            if (!preg_match('/^[0-9a-f]{2}$/', $sub) || !preg_match('/^[0-9a-f]{32}_[omt]\.(jpg|png|webp|gif)$/', $file)) {
                Response::notFound();
            }
            $path = $this->app->basePath('storage/uploads/' . $type . '/' . $sub . '/' . $file);
        } elseif ($type === 'audio') {
            if (!preg_match('/^[0-9a-f]{32}\.(mp3|m4a|ogg)$/', $file)) {
                Response::notFound();
            }
            $path = $this->app->basePath('storage/uploads/media/' . $file);
        } else {
            Response::notFound();
        }

        if (!is_file($path)) {
            Response::notFound();
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mimeMap = [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'mp3' => 'audio/mpeg',
            'm4a' => 'audio/mp4',
            'ogg' => 'audio/ogg',
        ];
        $mime = $mimeMap[$ext] ?? 'application/octet-stream';
        $size = (int) filesize($path);
        $mtime = (int) filemtime($path);
        $etag = '"' . dechex($mtime) . '-' . dechex($size) . '"';

        Response::sendSecurityHeaders();
        header('Cache-Control: public, max-age=2592000');
        header('ETag: ' . $etag);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');

        if ($type === 'audio') {
            $this->streamWithRange($path, $size, $mime);
        }

        if (trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
            http_response_code(304);
            exit;
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . $size);
        readfile($path);
        exit;
    }

    public function health(): void
    {
        $ok = (int) $this->app->db()->fetchColumn('SELECT 1') === 1;
        Response::json([
            'ok' => $ok,
            'app' => $this->app->config('app.name'),
            'version' => $this->app->config('app.version'),
            'time' => date('c'),
        ], $ok ? 200 : 503);
    }

    /** @param array<string, mixed>|null $invite */
    private function renderWeddingPage(?array $invite): void
    {
        $isOwner = $this->isCurrentTenantOwner();
        $path = $this->request->path();
        $isPublicTenantRoute = str_starts_with($path, '/w/') || $this->app->tenantViaSubdomain();
        $isDemoOrInvite = $path === '/demo' || $this->request->query('demo') === '1' || $invite !== null;
        $isGuestPreview = $this->request->query('preview') === 'guest'
            || $this->request->query('xem') === 'khach'
            || $isDemoOrInvite
            || $isPublicTenantRoute;
        $editMode = $isOwner && !$isGuestPreview;
        $siteConfig = new SiteConfigService($this->app->db(), $this->settings);

        if (!$isOwner && $this->settings->get('is_published', '1') !== '1') {
            $pub = $siteConfig->published();
            $this->view('public/locked', [
                'title' => 'Trang cưới đang được hoàn thiện',
                'heading' => (string) ($pub['groom_name'] ?? '') . ' & ' . (string) ($pub['bride_name'] ?? ''),
                'subtitle' => 'Trang thiệp cưới đang được cập nhật nội dung và sẽ sớm mở đón Quý khách.',
                'actionUrl' => '',
                'next' => $this->app->publicHomePath(),
            ], 'bare', 503);
        }

        $this->guardSiteLock();

        // Tách biệt Nháp - Xuất bản: Admin ở chế độ sửa đọc draft_content; khách mời luôn đọc published_content (AC-02.2 / NFR-03).
        $siteContent = $editMode ? $siteConfig->draft() : $siteConfig->published();
        $blocks = (array) ($siteContent['blocks'] ?? []);

        $groomName = (string) ($siteContent['groom_name'] ?? $this->settings->get('groom_name', 'Nguyễn Tuấn Kiệt'));
        $brideName = (string) ($siteContent['bride_name'] ?? $this->settings->get('bride_name', 'Nguyễn Thị Thanh Thúy'));
        $weddingDate = (string) ($siteContent['wedding_date'] ?? $this->settings->get('wedding_date', '2026-12-20'));

        $events = (array) ($siteContent['events'] ?? []);
        foreach ($events as &$ev) {
            $ev['lunar'] = LunarCalendar::fromSolarString((string) ($ev['date'] ?? ''));
            $ev['google_cal'] = IcsGenerator::googleCalendarUrl(
                (string) ($ev['title'] ?? 'Lễ cưới') . ' - ' . $groomName . ' & ' . $brideName,
                (string) ($ev['date'] ?? ''),
                (string) ($ev['time'] ?? '09:00'),
                (string) ($ev['end_time'] ?? '13:00'),
                trim((string) ($ev['venue'] ?? '') . ', ' . (string) ($ev['address'] ?? ''), ', '),
                'Trân trọng kính mời tham dự lễ cưới.'
            );
        }
        unset($ev);

        $albumModel = new AlbumModel($this->app->db());
        $photoModel = new PhotoModel($this->app->db());
        $guestPhotoModel = new GuestPhotoModel($this->app->db());
        $wishModel = new WishModel($this->app->db());

        $groomBin = $this->settings->get('gift_groom_bank_bin');
        $groomAcct = $this->settings->get('gift_groom_account');
        $brideBin = $this->settings->get('gift_bride_bank_bin');
        $brideAcct = $this->settings->get('gift_bride_account');

        $giftAccounts = [];
        if ($groomBin !== '' && $groomAcct !== '') {
            $giftAccounts[] = [
                'side' => 'groom',
                'label' => $this->lang->t('couple.groom_side'),
                'bank_name' => $this->settings->get('gift_groom_bank_name', 'Vietcombank'),
                'account' => $groomAcct,
                'holder' => $this->settings->get('gift_groom_holder', 'NGUYEN TUAN KIET'),
                'branch' => $this->settings->get('gift_groom_branch', 'PGD Sông Vệ'),
                'qr_image' => $this->settings->get('gift_groom_qr_image', '/assets/img/qr-vietcombank.jpg'),
                'payload' => VietQrService::buildPayload($groomBin, $groomAcct),
            ];
        }
        if ($brideBin !== '' && $brideAcct !== '') {
            $giftAccounts[] = [
                'side' => 'bride',
                'label' => $this->lang->t('couple.bride_side'),
                'bank_name' => $this->settings->get('gift_bride_bank_name'),
                'account' => $brideAcct,
                'holder' => $this->settings->get('gift_bride_holder', 'NGUYEN THI THANH THUY'),
                'branch' => $this->settings->get('gift_bride_branch'),
                'qr_image' => '',
                'payload' => VietQrService::buildPayload($brideBin, $brideAcct),
            ];
        }

        $theme = $this->activeTheme((string) ($siteContent['theme'] ?? 'hoang-kim'));
        $cardStyle = $this->request->query('mau') ?: $this->request->query('card');
        $cardStyles = $this->app->config('card_styles', []);
        if (!isset($cardStyles[$cardStyle])) {
            $cardStyle = (string) ($siteContent['card_style'] ?? 'wax-seal');
            if (!isset($cardStyles[$cardStyle])) {
                $cardStyle = 'wax-seal';
            }
        }

        $slotImages = (array) ($siteContent['slot_images'] ?? []);
        foreach ($slotImages as $slotKey => $slotMeta) {
            if (is_array($slotMeta) && !empty($slotMeta['file_key'])) {
                $slotImages[$slotKey]['url'] = ImageService::url(
                    (string) $slotMeta['file_key'],
                    'm',
                    (string) ($slotMeta['ext'] ?? 'jpg')
                );
            }
        }

        $stories = (array) ($siteContent['stories'] ?? []);
        foreach ($stories as &$st) {
            if (!empty($st['file_key'])) {
                $st['url'] = ImageService::url((string) $st['file_key'], 'm', (string) ($st['ext'] ?? 'jpg'));
            }
        }
        unset($st);

        $voice = InviteModel::buildVoice($invite);
        $displayGreeting = $this->lang->formatInternationalGreeting(
            (string) ($invite['name'] ?? ''),
            $voice['greeting']
        );

        $checklistSummary = $isOwner ? (new ChecklistModel($this->app->db()))->summary() : null;
        $onboardingChecklist = $editMode ? $siteConfig->onboardingChecklist() : null;
        $hasUnpublishedChanges = $editMode ? $siteConfig->hasUnpublishedChanges() : false;

        $themesConfig = $this->app->config('themes', []);
        $requestedTheme = $this->request->query('theme');
        $effectiveEffect = ($requestedTheme !== '' && isset($themesConfig[$requestedTheme]['default_effect']))
            ? (string) $themesConfig[$requestedTheme]['default_effect']
            : (string) ($siteContent['effect'] ?? 'gold');

        $localTracks = MusicCatalogService::localTracks();
        $uploadedTracks = MusicCatalogService::uploadedTracks($this->settings);
        $rawMusicPreset = (string) ($siteContent['music_preset'] ?? $this->settings->get('music_preset', MusicCatalogService::defaultKey()));
        $activeTrack = MusicCatalogService::resolveActive(
            $rawMusicPreset,
            $this->settings->get('music_file'),
            $this->settings->get('music_title'),
            $uploadedTracks
        );

        if ($isOwner && !headers_sent()) {
            header('Cache-Control: no-store, no-cache, must-revalidate, private');
            header('Pragma: no-cache');
        }

        $this->view('public/wedding', [
            'title' => $groomName . ' & ' . $brideName,
            'siteContent' => $siteContent,
            'blocks' => $blocks,
            'blockLabels' => SiteConfigService::STANDARD_BLOCKS,
            'theme' => $theme,
            'themes' => $themesConfig,
            'cardStyle' => $cardStyle,
            'cardStyles' => $cardStyles,
            'musicPresets' => MusicCatalogService::presetLabels(),
            'musicPreset' => $activeTrack['key'],
            'localTracks' => $localTracks,
            'builtinTracks' => MusicCatalogService::BUILTIN_TRACKS,
            'popularTracks' => MusicCatalogService::popularTracks(),
            'uploadedTracks' => $uploadedTracks,
            'activeTrack' => $activeTrack,
            'effect' => $effectiveEffect,
            'storyEnabled' => (bool) ($blocks['story'] ?? true),
            'slotImages' => $slotImages,
            'checklistSummary' => $checklistSummary,
            'onboardingChecklist' => $onboardingChecklist,
            'hasUnpublishedChanges' => $hasUnpublishedChanges,
            'invite' => $invite,
            'voice' => $voice,
            'displayGreeting' => $displayGreeting,
            'weddingLunar' => LunarCalendar::fromSolarString($weddingDate),
            'culturalDate' => $this->lang->formatCulturalDate($weddingDate),
            'supportedLangs' => Localization::SUPPORTED,
            'events' => $events,
            'stories' => $stories,
            'albums' => $albumModel->listAll(true),
            'photos' => $photoModel->recentApproved(24),
            'guestPhotos' => $guestPhotoModel->approved(24),
            'wishes' => $wishModel->approved(50),
            'giftAccounts' => $giftAccounts,
            'editMode' => $editMode,
            'autoOpenCard' => $this->request->query('no_card') !== '1',
        ], 'public');
    }

    private function guardSiteLock(): void
    {
        if ($this->isCurrentTenantOwner()) {
            return;
        }
        $hash = $this->settings->get('site_password_hash');
        if ($hash !== '' && !$this->app->session()->get($this->tenantSessionKey('site_unlocked'), false)) {
            $this->view('public/locked', [
                'title' => 'Trang cưới riêng tư',
                'heading' => $this->settings->get('groom_name') . ' & ' . $this->settings->get('bride_name'),
                'subtitle' => 'Trang thiệp cưới này yêu cầu mật khẩu từ gia chủ để xem thông tin chi tiết.',
                'actionUrl' => $this->tenantUrl('unlock'),
                'next' => $this->request->path(),
            ], 'bare');
        }
    }

    /** @param array<string, mixed> $album */
    private function isAlbumUnlocked(array $album): bool
    {
        if ($this->isCurrentTenantOwner() || $album['visibility'] === 'public') {
            return true;
        }
        if ($album['visibility'] === 'password') {
            $unlocked = (array) $this->app->session()->get($this->tenantSessionKey('unlocked_albums'), []);
            return in_array((int) $album['id'], $unlocked, true);
        }

        return false;
    }

    private function activeTheme(string $savedTheme): string
    {
        $themes = $this->app->config('themes', []);
        $requested = $this->request->query('theme');
        if ($requested !== '' && isset($themes[$requested])) {
            return $requested;
        }

        return isset($themes[$savedTheme]) ? $savedTheme : 'hoang-kim';
    }

    private function streamWithRange(string $path, int $size, string $mime): never
    {
        $start = 0;
        $end = $size - 1;
        $status = 200;

        $range = (string) ($_SERVER['HTTP_RANGE'] ?? '');
        if ($range !== '' && preg_match('/^bytes=(\d*)-(\d*)$/', trim($range), $m)) {
            if ($m[1] !== '') {
                $start = (int) $m[1];
                if ($m[2] !== '') {
                    $end = min((int) $m[2], $size - 1);
                }
            } elseif ($m[2] !== '') {
                $start = max(0, $size - (int) $m[2]);
            }
            if ($start > $end || $start >= $size) {
                http_response_code(416);
                header('Content-Range: bytes */' . $size);
                exit;
            }
            $status = 206;
        }

        $length = $end - $start + 1;
        http_response_code($status);
        header('Content-Type: ' . $mime);
        header('Accept-Ranges: bytes');
        header('Content-Length: ' . $length);
        if ($status === 206) {
            header("Content-Range: bytes {$start}-{$end}/{$size}");
        }

        $fp = fopen($path, 'rb');
        if ($fp !== false) {
            fseek($fp, $start);
            $remaining = $length;
            while ($remaining > 0 && !feof($fp)) {
                $chunk = fread($fp, min(65536, $remaining));
                if ($chunk === false || $chunk === '') {
                    break;
                }
                echo $chunk;
                $remaining -= strlen($chunk);
            }
            fclose($fp);
        }
        exit;
    }
}
