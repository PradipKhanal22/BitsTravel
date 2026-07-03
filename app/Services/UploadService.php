<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadService
{
    public function uploadCompressed(UploadedFile $file, string $directory, int $maxSize = 100): string
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $directory . '/' . $filename;
        $sourcePath = $file->getPathname();

        $imageInfo = @getimagesize($sourcePath);
        if ($imageInfo === false) {
            Storage::disk('public')->put($path, file_get_contents($sourcePath));
            return $path;
        }

        $mime = $imageInfo['mime'];
        $origWidth = $imageInfo[0];
        $origHeight = $imageInfo[1];

        if ($mime === 'image/jpeg') {
            $img = imagecreatefromjpeg($sourcePath);
        } elseif ($mime === 'image/png') {
            $img = imagecreatefrompng($sourcePath);
            imagealphablending($img, false);
            imagesavealpha($img, true);
        } elseif ($mime === 'image/webp') {
            $img = imagecreatefromwebp($sourcePath);
        } else {
            Storage::disk('public')->put($path, file_get_contents($sourcePath));
            return $path;
        }

        if ($img === false) {
            Storage::disk('public')->put($path, file_get_contents($sourcePath));
            return $path;
        }

        $newWidth = $origWidth;
        $newHeight = $origHeight;

        if ($origWidth > 1920 || $origHeight > 1920) {
            $scale = min(1920 / $origWidth, 1920 / $origHeight);
            $newWidth = (int) ($origWidth * $scale);
            $newHeight = (int) ($origHeight * $scale);
        }

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth - 1, $newHeight - 1, $transparent);
        }
        imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        $quality = 80;
        $encoded = $this->encodeImage($resized, $mime, $quality);
        $sizeKb = strlen($encoded) / 1024;

        while ($sizeKb > $maxSize && $quality > 10) {
            $quality -= 5;
            $encoded = $this->encodeImage($resized, $mime, $quality);
            $sizeKb = strlen($encoded) / 1024;
        }

        if ($sizeKb > $maxSize && $quality <= 10) {
            $scale = sqrt($maxSize / $sizeKb);
            $finalWidth = max(1, (int) ($newWidth * $scale));
            $finalHeight = max(1, (int) ($newHeight * $scale));
            $final = imagecreatetruecolor($finalWidth, $finalHeight);
            if ($mime === 'image/png' || $mime === 'image/webp') {
                imagealphablending($final, false);
                imagesavealpha($final, true);
                $transparent = imagecolorallocatealpha($final, 0, 0, 0, 127);
                imagefilledrectangle($final, 0, 0, $finalWidth - 1, $finalHeight - 1, $transparent);
            }
            imagecopyresampled($final, $resized, 0, 0, 0, 0, $finalWidth, $finalHeight, $newWidth, $newHeight);
            $encoded = $this->encodeImage($final, $mime, 10);
            imagedestroy($final);
        }

        imagedestroy($resized);
        imagedestroy($img);

        $finalPath = $this->getFinalPath($path, $mime);
        Storage::disk('public')->put($finalPath, $encoded);

        return $finalPath;
    }

    public function uploadMultipleCompressed(array $files, string $directory, int $maxSize = 100): array
    {
        $paths = [];
        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $paths[] = $this->uploadCompressed($file, $directory, $maxSize);
            }
        }
        return $paths;
    }

    public function delete(string $path): bool
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }

    public function replace(string $oldPath, UploadedFile $newFile, string $directory, int $maxSize = 100): string
    {
        $this->delete($oldPath);
        return $this->uploadCompressed($newFile, $directory, $maxSize);
    }

    private function encodeImage($img, string $mime, int $quality): string
    {
        ob_start();
        if ($mime === 'image/jpeg') {
            imagejpeg($img, null, $quality);
        } elseif ($mime === 'image/png') {
            $compression = (int) round((100 - $quality) * 9 / 100);
            imagepng($img, null, $compression);
        } elseif ($mime === 'image/webp') {
            imagewebp($img, null, $quality);
        }
        return ob_get_clean();
    }

    private function getFinalPath(string $path, string $mime): string
    {
        if ($mime === 'image/png') {
            return str_replace('.' . pathinfo($path, PATHINFO_EXTENSION), '.png', $path);
        }
        if ($mime === 'image/webp') {
            return str_replace('.' . pathinfo($path, PATHINFO_EXTENSION), '.webp', $path);
        }
        return $path;
    }
}
