<?php

declare(strict_types=1);

use InvitationCard\Controllers\Admin\AlbumAdminController;
use InvitationCard\Controllers\Admin\ChecklistController;
use InvitationCard\Controllers\Admin\ContentController;
use InvitationCard\Controllers\Admin\DashboardController;
use InvitationCard\Controllers\Admin\GuestAdminController;
use InvitationCard\Controllers\Admin\ModerationController;
use InvitationCard\Controllers\Admin\OnboardingController;
use InvitationCard\Controllers\Admin\PrintController;
use InvitationCard\Controllers\Admin\SettingsController;
use InvitationCard\Controllers\Admin\TableAdminController;
use InvitationCard\Controllers\AuthController;
use InvitationCard\Controllers\GuestController;
use InvitationCard\Controllers\HomeController;
use InvitationCard\Controllers\LandingController;
use InvitationCard\Controllers\SlideshowController;
use InvitationCard\Core\App;
use InvitationCard\Core\Autoloader;
use InvitationCard\Core\Request;
use InvitationCard\Core\Response;
use InvitationCard\Core\Router;
use InvitationCard\Services\TenantService;

$basePath = dirname(__DIR__);
require_once $basePath . '/src/Core/Autoloader.php';
Autoloader::register($basePath);

$app = App::boot($basePath);

if (!$app->config('app.debug', false)) {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

set_exception_handler(static function (\Throwable $e) use ($app): void {
    $logDir = $app->basePath('storage/logs');
    if (is_dir($logDir)) {
        @file_put_contents(
            $logDir . '/app-' . date('Y-m-d') . '.log',
            sprintf("[%s] %s in %s:%d\n", date('Y-m-d H:i:s'), $e->getMessage(), $e->getFile(), $e->getLine()),
            FILE_APPEND | LOCK_EX
        );
    }

    if ($app->config('app.debug', false)) {
        Response::html('<pre>' . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>', 500);
    }
    Response::html('<!doctype html><html lang="vi"><head><meta charset="utf-8"><title>Lỗi hệ thống</title></head><body style="font-family:system-ui,sans-serif;padding:48px;text-align:center;"><h1>Hệ thống đang tạm gián đoạn</h1><p>Vui lòng thử tải lại trang sau ít phút.</p></body></html>', 500);
});

$router = new Router();

// Tuyến đường trang chủ giới thiệu sản phẩm, cẩm nang cưới và trang cưới chính
$router->get('/', [LandingController::class, 'index']);
$router->get('/thiep-cuoi', [HomeController::class, 'index']);
$router->get('/demo', [HomeController::class, 'index']);
$router->get('/cam-nang', [LandingController::class, 'guideIndex']);
$router->get('/cam-nang/{slug}', [LandingController::class, 'guideDetail']);
$router->get('/health', [HomeController::class, 'health']);
$router->get('/moi/{slug}', [HomeController::class, 'invite']);
$router->post('/unlock', [HomeController::class, 'unlockSite']);
$router->get('/album/{slug}', [HomeController::class, 'album']);
$router->post('/album/{slug}/unlock', [HomeController::class, 'unlockAlbum']);
$router->get('/album/{slug}/zip', [HomeController::class, 'downloadAlbumZip']);
$router->get('/calendar/{id}', [HomeController::class, 'calendar']);
$router->get('/api/vietqr', [HomeController::class, 'vietqrPayload']);
$router->get('/media/{type}/{sub}/{file}', [HomeController::class, 'serveMedia']);
$router->get('/media/{type}/{file}', [HomeController::class, 'serveMedia']);

$router->post('/xac-nhan', [GuestController::class, 'rsvp']);
$router->post('/loi-chuc', [GuestController::class, 'wish']);
$router->get('/gui-anh', [GuestController::class, 'uploadPage']);
$router->post('/gui-anh', [GuestController::class, 'upload']);
$router->get('/upload-photo', [GuestController::class, 'uploadPage']);
$router->post('/upload-photo', [GuestController::class, 'upload']);

$router->get('/trinh-chieu', [SlideshowController::class, 'index']);
$router->get('/api/slideshow', [SlideshowController::class, 'feed']);

// Tuyến đường Multi-Tenant riêng cho từng cặp đôi theo cấu trúc /w/{tenant}/...
$router->get('/w/{tenant}', [HomeController::class, 'index']);
$router->get('/w/{tenant}/moi/{slug}', [HomeController::class, 'invite']);
$router->post('/w/{tenant}/unlock', [HomeController::class, 'unlockSite']);
$router->get('/w/{tenant}/album/{slug}', [HomeController::class, 'album']);
$router->post('/w/{tenant}/album/{slug}/unlock', [HomeController::class, 'unlockAlbum']);
$router->get('/w/{tenant}/album/{slug}/zip', [HomeController::class, 'downloadAlbumZip']);
$router->get('/w/{tenant}/calendar/{id}', [HomeController::class, 'calendar']);
$router->get('/w/{tenant}/api/vietqr', [HomeController::class, 'vietqrPayload']);
$router->post('/w/{tenant}/xac-nhan', [GuestController::class, 'rsvp']);
$router->post('/w/{tenant}/loi-chuc', [GuestController::class, 'wish']);
$router->get('/w/{tenant}/gui-anh', [GuestController::class, 'uploadPage']);
$router->post('/w/{tenant}/gui-anh', [GuestController::class, 'upload']);
$router->get('/w/{tenant}/upload-photo', [GuestController::class, 'uploadPage']);
$router->post('/w/{tenant}/upload-photo', [GuestController::class, 'upload']);
$router->get('/w/{tenant}/trinh-chieu', [SlideshowController::class, 'index']);
$router->get('/w/{tenant}/api/slideshow', [SlideshowController::class, 'feed']);
$router->get('/w/{tenant}/{slug}', [HomeController::class, 'invite']);

// Tuyến đường xác thực và quản trị
$router->any('/login', [AuthController::class, 'login']);
$router->any('/dang-nhap', [AuthController::class, 'login']);
$router->any('/register', [AuthController::class, 'register']);
$router->any('/dang-ky', [AuthController::class, 'register']);
$router->any('/admin/login', [AuthController::class, 'login']);
$router->any('/admin/register', [AuthController::class, 'register']);
$router->post('/admin/logout', [AuthController::class, 'logout']);

$router->get('/admin', [DashboardController::class, 'index']);
$router->any('/admin/onboarding', [OnboardingController::class, 'index']);
$router->post('/admin/content/inline', [ContentController::class, 'inlineSave']);
$router->post('/admin/content/datetime', [ContentController::class, 'saveDateTime']);
$router->get('/admin/content/card-preview', [ContentController::class, 'cardPreview']);
$router->post('/admin/content/appearance', [ContentController::class, 'updateAppearance']);
$router->post('/admin/content/blocks', [ContentController::class, 'updateBlock']);
$router->post('/admin/content/publish', [ContentController::class, 'publish']);
$router->post('/admin/content/events', [ContentController::class, 'saveEvents']);
$router->post('/admin/content/events-ajax', [ContentController::class, 'saveEventsAjax']);
$router->post('/admin/content/resolve-map', [ContentController::class, 'resolveMapAjax']);
$router->post('/admin/content/stories', [ContentController::class, 'saveStories']);
$router->post('/admin/content/stories-ajax', [ContentController::class, 'saveStoriesAjax']);
$router->post('/admin/content/slot-upload', [ContentController::class, 'uploadSlotImage']);
$router->post('/admin/content/slot-position', [ContentController::class, 'saveSlotPosition']);
$router->post('/admin/content/music', [ContentController::class, 'saveMusicAjax']);
$router->post('/admin/content/album-upload', [ContentController::class, 'uploadAlbumPhotosAjax']);
$router->post('/admin/content/album-delete', [ContentController::class, 'deleteAlbumPhotoAjax']);

$router->get('/admin/guests', [GuestAdminController::class, 'index']);
$router->post('/admin/guests/store', [GuestAdminController::class, 'store']);
$router->post('/admin/guests/{id}/update', [GuestAdminController::class, 'update']);
$router->post('/admin/guests/{id}/delete', [GuestAdminController::class, 'delete']);
$router->post('/admin/guests/import', [GuestAdminController::class, 'bulkImport']);
$router->get('/admin/guests/export', [GuestAdminController::class, 'exportCsv']);
$router->get('/admin/guests/export-xlsx', [GuestAdminController::class, 'exportXlsx']);

$router->get('/admin/tables', [TableAdminController::class, 'index']);
$router->post('/admin/tables/store', [TableAdminController::class, 'store']);
$router->post('/admin/tables/{id}/delete', [TableAdminController::class, 'delete']);
$router->post('/admin/tables/assign', [TableAdminController::class, 'assign']);

$router->get('/admin/albums', [AlbumAdminController::class, 'index']);
$router->post('/admin/albums/store', [AlbumAdminController::class, 'store']);
$router->post('/admin/albums/{id}/delete', [AlbumAdminController::class, 'delete']);
$router->post('/admin/albums/upload', [AlbumAdminController::class, 'uploadPhotos']);
$router->post('/admin/photos/{id}/delete', [AlbumAdminController::class, 'deletePhoto']);

$router->get('/admin/moderation', [ModerationController::class, 'index']);
$router->post('/admin/moderation/wishes/{id}/status', [ModerationController::class, 'wishStatus']);
$router->post('/admin/moderation/wishes/{id}/delete', [ModerationController::class, 'deleteWish']);
$router->post('/admin/moderation/photos/{id}/status', [ModerationController::class, 'photoStatus']);
$router->post('/admin/moderation/guest-photos/{id}/status', [ModerationController::class, 'guestPhotoStatus']);

$router->get('/admin/checklist', [ChecklistController::class, 'index']);
$router->post('/admin/checklist/store', [ChecklistController::class, 'store']);
$router->post('/admin/checklist/{id}/toggle', [ChecklistController::class, 'toggle']);
$router->post('/admin/checklist/{id}/budget', [ChecklistController::class, 'updateBudget']);
$router->post('/admin/checklist/{id}/delete', [ChecklistController::class, 'delete']);

$router->get('/admin/print', [PrintController::class, 'index']);

$router->get('/admin/settings', [SettingsController::class, 'index']);
$router->post('/admin/settings/save', [SettingsController::class, 'save']);
$router->post('/admin/settings/slug', [SettingsController::class, 'updateSlug']);
$router->post('/admin/settings/gdrive', [SettingsController::class, 'saveGoogleDrive']);
$router->post('/admin/settings/gdrive-test', [SettingsController::class, 'testGoogleDrive']);
$router->post('/admin/settings/music', [SettingsController::class, 'uploadMusic']);
$router->post('/admin/settings/password', [SettingsController::class, 'changePassword']);
$router->get('/admin/settings/backup', [SettingsController::class, 'backupDb']);

// Đường dẫn rút gọn cho thiệp mời cá nhân hóa theo slug ở cấp gốc
$router->get('/{slug}', [HomeController::class, 'invite']);

$request = new Request();

// Hỗ trợ tùy chọn Wildcard Subdomain (<slug>.<domain>) khi triển khai tên miền thật
$reqPath = $request->path();
if (!str_starts_with($reqPath, '/admin')
    && !str_starts_with($reqPath, '/w/')
    && !str_starts_with($reqPath, '/media/')
    && !in_array($reqPath, ['/login', '/register', '/dang-nhap', '/dang-ky', '/health'], true)) {
    $subSlug = TenantService::resolveSubdomainSlug(
        (string) ($_SERVER['HTTP_HOST'] ?? ''),
        (string) $app->config('app.root_domain', '')
    );
    if ($subSlug !== '') {
        $subWedding = TenantService::findBySlug($app->masterDb(), $subSlug);
        if ($subWedding !== null) {
            $app->activateTenant($subWedding, true);
        }
    }
}

$router->dispatch($request);
