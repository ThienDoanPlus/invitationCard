<?php

declare(strict_types=1);

namespace InvitationCard\Services;

use InvitationCard\Core\App;

/**
 * Xử lý hình ảnh tải lên an toàn: kiểm tra Magic Bytes, MIME, chống decompression bomb, loại bỏ EXIF và nén tối ưu.
 */
final class ImageService
{
    private const ALLOWED_MIME = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    private const MAX_PIXELS = 48_000_000;
    private const THUMB_PX = 640;
    private const MEDIUM_PX = 1920;

    /**
     * Kiểm tra chữ ký byte đầu tệp (Magic Bytes) chống giả mạo đuôi .php/.exe thành .jpg (BR-05.1).
     */
    public static function detectMagicMime(string $path): ?string
    {
        $fh = @fopen($path, 'rb');
        if ($fh === false) {
            return null;
        }
        $head = (string) fread($fh, 16);
        fclose($fh);

        if (strlen($head) < 4) {
            return null;
        }

        if (str_starts_with($head, "\xFF\xD8\xFF")) {
            return 'image/jpeg';
        }
        if (str_starts_with($head, "\x89PNG\r\n\x1A\n")) {
            return 'image/png';
        }
        if (str_starts_with($head, 'GIF87a') || str_starts_with($head, 'GIF89a')) {
            return 'image/gif';
        }
        if (str_starts_with($head, 'RIFF') && substr($head, 8, 4) === 'WEBP') {
            return 'image/webp';
        }
        if (substr($head, 4, 4) === 'ftyp' && preg_match('/^(heic|heix|mif1|msf1)/', substr($head, 8, 4)) === 1) {
            return 'image/heic';
        }

        return null;
    }

    /**
     * @return array{ok: true, file_key: string, ext: string, width: int, height: int, size_bytes: int}|array{ok: false, error: string, code: int}
     */
    public static function processUpload(string $tmpPath, int $maxMb = 10, string $bucket = 'photos', bool $stripExifOriginal = false): array
    {
        if (!is_file($tmpPath) || filesize($tmpPath) === 0) {
            return ['ok' => false, 'error' => 'Tệp hình ảnh rỗng hoặc không đọc được.', 'code' => 400];
        }

        $sizeBytes = (int) filesize($tmpPath);
        if ($sizeBytes > $maxMb * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Kích thước ảnh vượt quá giới hạn ' . $maxMb . ' MB.', 'code' => 413];
        }

        $magicMime = self::detectMagicMime($tmpPath);
        if ($magicMime === 'image/heic') {
            return [
                'ok' => false,
                'error' => 'Ảnh định dạng HEIC từ iPhone chưa được GD hỗ trợ trực tiếp. Vui lòng chọn ảnh JPEG/PNG hoặc bật định dạng Tương thích nhất trên iPhone.',
                'code' => 400,
            ];
        }
        if ($magicMime === null || !isset(self::ALLOWED_MIME[$magicMime])) {
            return ['ok' => false, 'error' => 'Tệp không có chữ ký hình ảnh hợp lệ (từ chối tệp giả mạo định dạng).', 'code' => 400];
        }

        $info = @getimagesize($tmpPath);
        if (!is_array($info) || empty($info['mime']) || $info['mime'] !== $magicMime) {
            return ['ok' => false, 'error' => 'Nội dung tệp không phải hình ảnh hợp lệ (chỉ hỗ trợ JPG, PNG, WEBP, GIF).', 'code' => 400];
        }

        $width = (int) $info[0];
        $height = (int) $info[1];
        if ($width < 1 || $height < 1 || ((float) $width * (float) $height) > self::MAX_PIXELS) {
            return ['ok' => false, 'error' => 'Độ phân giải ảnh không hợp lệ hoặc vượt quá giới hạn hệ thống.', 'code' => 400];
        }

        $safeBucket = $bucket === 'guest_photos' ? 'guest_photos' : 'photos';
        $fileKey = bin2hex(random_bytes(16));
        $ext = self::ALLOWED_MIME[$magicMime];

        // Nếu cặp đôi đã bật lưu trữ Google Drive cho nhóm ảnh này: nén gọn và đẩy thẳng sang Drive (0 MB trên ổ cứng máy chủ)
        if (GoogleDriveService::isEnabledFor($safeBucket)) {
            $driveBytes = '';
            $finalW = $width;
            $finalH = $height;
            $uploadExt = $ext;
            $uploadMime = $magicMime;

            if (function_exists('imagecreatetruecolor')) {
                $img = self::loadGd($tmpPath, $magicMime);
                if ($img === null) {
                    return ['ok' => false, 'error' => 'Không thể giải mã dữ liệu ảnh, vui lòng chọn tệp khác.', 'code' => 400];
                }
                $img = self::fixOrientation($img, $tmpPath, $magicMime);
                $finalW = imagesx($img);
                $finalH = imagesy($img);

                $tmpOut = tempnam(sys_get_temp_dir(), 'ic_gd_');
                if ($tmpOut !== false) {
                    self::saveResized($img, $tmpOut, self::MEDIUM_PX, 86);
                    $driveBytes = (string) @file_get_contents($tmpOut);
                    @unlink($tmpOut);
                    $uploadExt = 'jpg';
                    $uploadMime = 'image/jpeg';
                }
                imagedestroy($img);
            }

            if ($driveBytes === '') {
                $driveBytes = (string) @file_get_contents($tmpPath);
            }

            $driveName = $safeBucket . '_' . date('Ymd_His') . '_' . substr($fileKey, 0, 8) . '.' . $uploadExt;
            $pushed = GoogleDriveService::uploadBinary($driveBytes, $driveName, $uploadMime, $safeBucket);
            if ($pushed['ok']) {
                return [
                    'ok' => true,
                    'file_key' => $pushed['file_key'],
                    'ext' => $uploadExt,
                    'width' => $finalW,
                    'height' => $finalH,
                    'size_bytes' => $pushed['size_bytes'],
                ];
            }

            $driveCfg = GoogleDriveService::config();
            if (!$driveCfg['fallback_local']) {
                return [
                    'ok' => false,
                    'error' => 'Không thể đẩy ảnh lên Google Drive: ' . $pushed['error'],
                    'code' => 502,
                ];
            }
        }

        $subDir = substr($fileKey, 0, 2);
        $destDir = App::get()->basePath('storage/uploads/' . $safeBucket . '/' . $subDir);
        if (!is_dir($destDir) && !mkdir($destDir, 0755, true)) {
            return ['ok' => false, 'error' => 'Không thể khởi tạo thư mục lưu trữ ảnh.', 'code' => 500];
        }

        $origPath = $destDir . '/' . $fileKey . '_o.' . $ext;
        $medPath = $destDir . '/' . $fileKey . '_m.jpg';
        $thumbPath = $destDir . '/' . $fileKey . '_t.jpg';

        if (!function_exists('imagecreatetruecolor')) {
            if (!copy($tmpPath, $origPath)) {
                return ['ok' => false, 'error' => 'Không thể lưu tệp ảnh.', 'code' => 500];
            }
            copy($origPath, $medPath);
            copy($origPath, $thumbPath);

            return [
                'ok' => true,
                'file_key' => $fileKey,
                'ext' => $ext,
                'width' => $width,
                'height' => $height,
                'size_bytes' => $sizeBytes,
            ];
        }

        $img = self::loadGd($tmpPath, $magicMime);
        if ($img === null) {
            return ['ok' => false, 'error' => 'Không thể giải mã dữ liệu ảnh, vui lòng chọn tệp khác.', 'code' => 400];
        }

        $img = self::fixOrientation($img, $tmpPath, $magicMime);
        $finalW = imagesx($img);
        $finalH = imagesy($img);

        if ($stripExifOriginal) {
            $ext = 'jpg';
            $origPath = $destDir . '/' . $fileKey . '_o.jpg';
            self::saveResized($img, $origPath, self::MEDIUM_PX, 90);
        } elseif (!copy($tmpPath, $origPath)) {
            imagedestroy($img);
            return ['ok' => false, 'error' => 'Không thể lưu bản ảnh gốc.', 'code' => 500];
        }

        self::saveResized($img, $medPath, self::MEDIUM_PX, 86);
        self::saveResized($img, $thumbPath, self::THUMB_PX, 82);
        imagedestroy($img);

        return [
            'ok' => true,
            'file_key' => $fileKey,
            'ext' => $ext,
            'width' => $finalW,
            'height' => $finalH,
            'size_bytes' => (int) @filesize($origPath),
        ];
    }

    public static function removePhoto(string $fileKey, string $ext, string $bucket = 'photos'): void
    {
        if (GoogleDriveService::isDriveKey($fileKey)) {
            GoogleDriveService::deleteFile($fileKey);
            return;
        }

        $safeBucket = $bucket === 'guest_photos' ? 'guest_photos' : 'photos';
        $subDir = substr($fileKey, 0, 2);
        $dir = App::get()->basePath('storage/uploads/' . $safeBucket . '/' . $subDir);
        foreach ([$fileKey . '_o.' . $ext, $fileKey . '_m.jpg', $fileKey . '_t.jpg'] as $name) {
            $path = $dir . '/' . $name;
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public static function url(string $fileKey, string $size = 'm', string $ext = 'jpg', string $bucket = 'photos'): string
    {
        if (GoogleDriveService::isDriveKey($fileKey)) {
            return GoogleDriveService::imageUrl($fileKey, $size);
        }

        $safeBucket = $bucket === 'guest_photos' ? 'guest_photos' : 'photos';
        $sub = substr($fileKey, 0, 2);
        $suffix = $size === 'o' ? '_o.' . $ext : '_' . $size . '.jpg';

        return '/media/' . $safeBucket . '/' . $sub . '/' . $fileKey . $suffix;
    }

    private static function loadGd(string $path, string $mime): ?\GdImage
    {
        $im = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            'image/gif' => @imagecreatefromgif($path),
            default => false,
        };

        return $im instanceof \GdImage ? $im : null;
    }

    private static function fixOrientation(\GdImage $img, string $path, string $mime): \GdImage
    {
        if ($mime !== 'image/jpeg' || !function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data($path, 'IFD0');
        $orientation = is_array($exif) && isset($exif['Orientation']) ? (int) $exif['Orientation'] : 1;

        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };
        if ($angle === 0) {
            return $img;
        }
        $rotated = imagerotate($img, $angle, 0);
        if ($rotated instanceof \GdImage) {
            imagedestroy($img);
            return $rotated;
        }

        return $img;
    }

    private static function saveResized(\GdImage $src, string $dest, int $maxSide, int $quality): void
    {
        $w = imagesx($src);
        $h = imagesy($src);
        $ratio = min(1.0, $maxSide / max($w, $h));
        $nw = max(1, (int) round($w * $ratio));
        $nh = max(1, (int) round($h * $ratio));

        $canvas = imagecreatetruecolor($nw, $nh);
        if (!$canvas instanceof \GdImage) {
            return;
        }
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imageinterlace($canvas, true);
        @imagejpeg($canvas, $dest, $quality);
        imagedestroy($canvas);
    }
}
