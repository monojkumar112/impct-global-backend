<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ImageUploadService
{
    public const MAX_UPLOAD_KB = 10240;

    public function upload(UploadedFile $image, string $directory, int $maxWidth = 1920, int $quality = 80): string
    {
        $uploadDir = public_path($directory);

        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            throw new \RuntimeException('Upload directory could not be created: ' . $directory);
        }

        if (!is_writable($uploadDir)) {
            throw new \RuntimeException('Upload directory is not writable: ' . $directory);
        }

        $realPath = $image->getRealPath();

        if (!$realPath || !is_readable($realPath)) {
            throw new \RuntimeException('Could not read uploaded file.');
        }

        // Prefer Imagick when available (better WebP + CMYK JPEG support).
        if (extension_loaded('imagick') && class_exists(\Imagick::class)) {
            try {
                return $this->uploadWithImagick($image, $uploadDir, $directory, $maxWidth, $quality);
            } catch (\Throwable $e) {
                Log::warning('Imagick upload failed, falling back to GD.', [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return $this->uploadWithGd($image, $uploadDir, $directory, $maxWidth, $quality);
    }

    public function delete(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $fullPath = public_path($relativePath);

        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }
    }

    protected function uploadWithImagick(
        UploadedFile $image,
        string $uploadDir,
        string $directory,
        int $maxWidth,
        int $quality
    ): string {
        $imagick = new \Imagick($image->getRealPath());
        $imagick->setImageOrientation(\Imagick::ORIENTATION_TOPLEFT);

        if (method_exists($imagick, 'autoOrient')) {
            $imagick->autoOrient();
        }

        if ($imagick->getImageWidth() > $maxWidth) {
            $imagick->resizeImage($maxWidth, 0, \Imagick::FILTER_LANCZOS, 1);
        }

        $baseName = time() . '_' . uniqid();

        if (count($imagick->queryFormats('WEBP')) > 0) {
            $imagick->setImageFormat('webp');
            $imagick->setImageCompressionQuality($quality);
            $fileName = $baseName . '.webp';
            $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
            $imagick->writeImage($fullPath);
            $imagick->clear();
            $imagick->destroy();

            return trim($directory, '/') . '/' . $fileName;
        }

        // Fallback: keep a compressed JPEG if WebP codec is missing.
        $imagick->setImageFormat('jpeg');
        $imagick->setImageCompressionQuality($quality);
        $fileName = $baseName . '.jpg';
        $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
        $imagick->writeImage($fullPath);
        $imagick->clear();
        $imagick->destroy();

        return trim($directory, '/') . '/' . $fileName;
    }

    protected function uploadWithGd(
        UploadedFile $image,
        string $uploadDir,
        string $directory,
        int $maxWidth,
        int $quality
    ): string {
        $img = $this->createGdImage($image);

        if ($img === false) {
            throw new \RuntimeException('The uploaded image could not be processed by GD.');
        }

        $img = $this->prepareImageResource($img, $image);
        $img = $this->resizeIfNeeded($img, $maxWidth);

        $baseName = time() . '_' . uniqid();
        $supportsWebp = function_exists('imagewebp');

        if ($supportsWebp) {
            $fileName = $baseName . '.webp';
            $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
            $result = @imagewebp($img, $fullPath, $quality);

            if ($result && file_exists($fullPath) && filesize($fullPath) > 0) {
                imagedestroy($img);

                return trim($directory, '/') . '/' . $fileName;
            }

            @unlink($fullPath);
            Log::warning('GD imagewebp failed; saving JPEG fallback.');
        }

        // Fallback when WebP is unavailable or write fails.
        if (!function_exists('imagejpeg')) {
            imagedestroy($img);
            throw new \RuntimeException('Neither WebP nor JPEG output is available on this server.');
        }

        $fileName = $baseName . '.jpg';
        $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

        // Flatten onto white for JPEG (no alpha).
        $width = imagesx($img);
        $height = imagesy($img);
        $flat = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($flat, 255, 255, 255);
        imagefilledrectangle($flat, 0, 0, $width, $height, $white);
        imagecopy($flat, $img, 0, 0, 0, 0, $width, $height);
        imagedestroy($img);

        $result = @imagejpeg($flat, $fullPath, $quality);
        imagedestroy($flat);

        if (!$result || !file_exists($fullPath) || filesize($fullPath) === 0) {
            @unlink($fullPath);
            throw new \RuntimeException('The uploaded image could not be saved. Check folder permissions for uploads/team.');
        }

        return trim($directory, '/') . '/' . $fileName;
    }

    /**
     * Create a GD resource from common formats (handles picky servers better than string-only).
     *
     * @return resource|\GdImage|false
     */
    protected function createGdImage(UploadedFile $image)
    {
        $path = $image->getRealPath();
        $mime = strtolower((string) $image->getMimeType());
        $ext = strtolower($image->getClientOriginalExtension() ?? '');

        $img = false;

        if (str_contains($mime, 'jpeg') || in_array($ext, ['jpg', 'jpeg'], true)) {
            if (function_exists('imagecreatefromjpeg')) {
                $img = @imagecreatefromjpeg($path);
            }
        } elseif (str_contains($mime, 'png') || $ext === 'png') {
            if (function_exists('imagecreatefrompng')) {
                $img = @imagecreatefrompng($path);
            }
        } elseif (str_contains($mime, 'webp') || $ext === 'webp') {
            if (function_exists('imagecreatefromwebp')) {
                $img = @imagecreatefromwebp($path);
            }
        }

        if ($img !== false) {
            return $img;
        }

        $contents = @file_get_contents($path);

        if ($contents === false) {
            return false;
        }

        return @imagecreatefromstring($contents);
    }

    protected function prepareImageResource($img, UploadedFile $image)
    {
        $ext = strtolower($image->getClientOriginalExtension() ?? '');

        if (!imageistruecolor($img)) {
            if (function_exists('imagepalettetotruecolor')) {
                @imagepalettetotruecolor($img);
            } else {
                $width = imagesx($img);
                $height = imagesy($img);
                $trueColor = imagecreatetruecolor($width, $height);

                if (in_array($ext, ['png', 'gif', 'webp'], true)) {
                    imagealphablending($trueColor, false);
                    imagesavealpha($trueColor, true);
                    $transparent = imagecolorallocatealpha($trueColor, 0, 0, 0, 127);
                    imagefilledrectangle($trueColor, 0, 0, $width, $height, $transparent);
                }

                imagecopyresampled($trueColor, $img, 0, 0, 0, 0, $width, $height, $width, $height);
                imagedestroy($img);

                return $trueColor;
            }
        }

        if (in_array($ext, ['png', 'webp'], true)) {
            imagealphablending($img, false);
            imagesavealpha($img, true);
        }

        return $img;
    }

    protected function resizeIfNeeded($img, int $maxWidth)
    {
        $width = imagesx($img);
        $height = imagesy($img);

        if ($width <= $maxWidth) {
            return $img;
        }

        $newWidth = $maxWidth;
        $newHeight = (int) round($height * ($newWidth / $width));
        $resized = imagecreatetruecolor($newWidth, $newHeight);

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);

        imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($img);

        return $resized;
    }
}
