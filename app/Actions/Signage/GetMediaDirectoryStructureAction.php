<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use Illuminate\Support\Facades\Storage;

class GetMediaDirectoryStructureAction
{
    public function execute(string $path = ''): array
    {
        $disk = Storage::disk('public');
        $basePath = 'signage/media';
        $targetPath = $path ? $basePath . '/' . $path : $basePath;

        if (!$disk->exists($basePath)) {
            $disk->makeDirectory($basePath);
        }

        // 🌟 修正：使用 basename 準確取得資料夾名稱
        $directories = array_map(function ($dir) {
            return basename($dir);
        }, $disk->directories($targetPath));

        $files = $disk->files($targetPath);
        $validExtensions = ['jpg', 'jpeg', 'png', 'webp', 'mp4'];

        $mediaFiles = [];
        foreach ($files as $file) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, $validExtensions, true)) {
                $mediaFiles[] = [
                    'name' => basename($file),
                    'url'  => $disk->url($file),
                    'size' => $disk->size($file),
                    'time' => $disk->lastModified($file),
                ];
            }
        }

        usort($mediaFiles, function ($a, $b) {
            return strnatcmp($a['name'], $b['name']);
        });

        return [
            'directories' => array_values($directories),
            'files'       => $mediaFiles,
        ];
    }
}
