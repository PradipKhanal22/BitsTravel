<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadService
{
    public function upload(UploadedFile $file, string $directory = 'uploads'): string
    {
        return $file->store($directory, 'public');
    }

    public function uploadMultiple(array $files, string $directory = 'uploads'): array
    {
        $paths = [];
        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $paths[] = $file->store($directory, 'public');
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

    public function replace(string $oldPath, UploadedFile $newFile, string $directory = 'uploads'): string
    {
        $this->delete($oldPath);
        return $this->upload($newFile, $directory);
    }
}
