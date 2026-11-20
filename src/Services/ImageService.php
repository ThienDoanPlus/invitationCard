<?php

declare(strict_types=1);

namespace InvitationCard\Services;

use InvitationCard\Core\App;

/**
 * Xử lý hình ảnh tải lên an toàn: kiểm tra MIME, chống decompression bomb, xoay EXIF và sinh ảnh thu nhỏ.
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
    private const MEDIUM_PX = 1600;

    /**
     * @return array{ok: true, file_key: string, ext: string, width: int, height: int, size_bytes: int}|array{ok: false, error: string}
     */
    public static function processUpload(string $tmpPath, int $maxMb = 25): array
    {
        if (!is_file($tmpPath) || filesize($tmpPath) === 0) {
            return ['ok' => false, 'error' => 'Tệp hình ảnh rỗng hoặc không đọc được.'];
        }

        $sizeBytes = (int) filesize($tmpPath);
        if ($sizeBytes > $maxMb * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Kích thước ảnh vượt quá giới hạn ' . $maxMb . ' MB.'];
        }

        $info = @getimagesize($tmpPath);
        if (!is_array($info) || empty($info['mime'])) {
            return ['ok' => false, 'error' => 'Tệp không phải hình ảnh hợp lệ (chỉ hỗ trợ JPG, PNG, WEBP, GIF).'];
        }

        $mime = (string) $info['mime'];
        if (!isset(self::ALLOWED_MIME[$mime])) {
            return ['ok' => false, 'error' => 'Định dạng ' . $mime . ' không được hỗ trợ.'];
        }

        $width = (int) $info[0];
        $height = (int) $info[1];
        if ($width < 1 || $height < 1 || ((float) $width * (float) $height) > self::MAX_PIXELS) {
            return ['ok' => false, 'error' => 'Độ phân giải ảnh không hợp lệ hoặc vượt quá giới hạn hệ thống.'];
        }

        $fileKey = bin2hex(random_bytes(16));
        $subDir = substr($fileKey, 0, 2);
        $destDir = App::get()->basePath('storage/uploads/photos/' . $subDir);
        if (!is_dir($destDir) && !mkdir($destDir, 0755, true)) {
            return ['ok' => false, 'error' => 'Không thể khởi tạo thư mục lưu trữ ảnh.'];
        }

        $ext = self::ALLOWED_MIME[$mime];
        $origPath = $destDir . '/' . $fileKey . '_o.' . $ext;
        $medPath = $destDir . '/' . $fileKey . '_m.jpg';
        $thumbPath = $destDir . '/' . $fileKey . '_t.jpg';

        if (!function_exists('imagecreatetruecolor')) {
            if (!copy($tmpPath, $origPath)) {
                return ['ok' => false, 'error' => 'Không thể lưu tệp ảnh.'];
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

        $img = self::loadGd($tmpPath, $mime);
        if ($img === null) {
            return ['ok' => false, 'error' => 'Không thể đọc dữ liệu ảnh, vui lòng chọn tệp khác.'];
        }

        $img = self::fixOrientation($img, $tmpPath, $mime);
        $finalW = imagesx($img);
        $finalH = imagesy($img);

        if (!copy($tmpPath, $origPath)) {
            imagedestroy($img);
            return ['ok' => false, 'error' => 'Không thể lưu bản ảnh gốc.'];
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
            'size_bytes' => (int) filesize($origPath),
        ];
    }

    public static function removePhoto(string $fileKey, string $ext): void
    {
        $subDir = substr($fileKey, 0, 2);
        $dir = App::get()->basePath('storage/uploads/photos/' . $subDir);
        foreach ([$fileKey . '_o.' . $ext, $fileKey . '_m.jpg', $fileKey . '_t.jpg'] as $name) {
            $path = $dir . '/' . $name;
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public static function url(string $fileKey, string $size = 'm', string $ext = 'jpg'): string
    {
        $sub = substr($fileKey, 0, 2);
        $suffix = $size === 'o' ? '_o.' . $ext : '_' . $size . '.jpg';

        return '/media/photos/' . $sub . '/' . $fileKey . $suffix;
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
