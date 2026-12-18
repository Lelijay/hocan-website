<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Turns an uploaded gallery photo into two web-ready files:
 * a 1600 px wide version and a 480 px thumbnail (under thumbs/).
 *
 * Re-encoding through GD strips EXIF metadata (so phone GPS locations never
 * reach the site) and applies the EXIF orientation so portraits stay upright.
 * The thumbnail path is derived from the stored path: <dir>/thumbs/<name>.<ext>.
 */
class GalleryImageProcessor
{
    public const LARGE_WIDTH = 1600;

    public const THUMB_WIDTH = 480;

    public const JPEG_QUALITY = 82;

    public function store(UploadedFile $file, string $directory = 'news-gallery'): string
    {
        $directory = trim($directory, '/');
        $realPath = $file->getRealPath();
        $bytes = $realPath ? (string) file_get_contents($realPath) : '';
        $info = $bytes !== '' ? @getimagesizefromstring($bytes) : false;

        if (! $info || empty($info[0]) || empty($info[1])) {
            throw new \RuntimeException('The file is not a readable image.');
        }

        // Without GD (unlikely, but a safety net) store the original untouched.
        if (! function_exists('imagecreatefromstring')) {
            $name = Str::lower(Str::random(20)).'.'.$this->extensionFor((int) $info[2]);
            Storage::disk('public')->put($directory.'/'.$name, $bytes);

            return $directory.'/'.$name;
        }

        $source = @imagecreatefromstring($bytes);
        if (! $source) {
            throw new \RuntimeException('The image could not be decoded.');
        }

        $source = $this->applyOrientation($source, $realPath, (int) $info[2]);
        $ext = $this->extensionFor((int) $info[2]);
        $name = Str::lower(Str::random(20)).'.'.$ext;
        $path = $directory.'/'.$name;
        $thumbPath = $directory.'/thumbs/'.$name;

        $disk = Storage::disk('public');

        $large = $this->fit($source, self::LARGE_WIDTH, $ext);
        $disk->put($path, $this->encode($large, $ext));
        imagedestroy($large);

        $thumb = $this->fit($source, self::THUMB_WIDTH, $ext);
        $disk->put($thumbPath, $this->encode($thumb, $ext));
        imagedestroy($thumb);

        imagedestroy($source);

        return $path;
    }

    private function extensionFor(int $type): string
    {
        return match ($type) {
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
            default => 'jpg',
        };
    }

    private function encode(\GdImage $image, string $ext): string
    {
        ob_start();

        match ($ext) {
            'png' => imagepng($image, null, 6),
            'webp' => function_exists('imagewebp') ? imagewebp($image, null, self::JPEG_QUALITY) : imagejpeg($image, null, self::JPEG_QUALITY),
            default => imagejpeg($image, null, self::JPEG_QUALITY),
        };

        return (string) ob_get_clean();
    }

    private function fit(\GdImage $source, int $maxWidth, string $ext): \GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= $maxWidth) {
            $newWidth = $width;
            $newHeight = $height;
        } else {
            $newWidth = $maxWidth;
            $newHeight = max(1, (int) round($height * ($maxWidth / $width)));
        }

        $canvas = imagecreatetruecolor($newWidth, $newHeight);

        if ($ext === 'png') {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefilledrectangle($canvas, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $canvas;
    }

    /**
     * Phone photos often store rotation in EXIF instead of rotating pixels.
     */
    private function applyOrientation(\GdImage $image, string $realPath, int $type): \GdImage
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data') || ! $realPath) {
            return $image;
        }

        $exif = @exif_read_data($realPath);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        if ($rotated) {
            imagedestroy($image);
            $image = $rotated;
        }

        if ($orientation === 2) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        } elseif ($orientation === 4) {
            imageflip($image, IMG_FLIP_VERTICAL);
        } elseif ($orientation === 5) {
            $rotated = imagerotate($image, -90, 0);
            imagedestroy($image);
            $image = $rotated;
            imageflip($image, IMG_FLIP_HORIZONTAL);
        } elseif ($orientation === 7) {
            $rotated = imagerotate($image, 90, 0);
            imagedestroy($image);
            $image = $rotated;
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return $image;
    }
}
