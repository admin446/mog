<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use Illuminate\Support\Facades\Storage;

class DeleteMediaAction
{
    public function execute(string $itemPath, string $type): bool
    {
        $disk = Storage::disk('public');
        $fullPath = 'signage/media/' . $itemPath;

        if (!$disk->exists($fullPath)) {
            return false;
        }

        if ($type === 'directory') {
            return $disk->deleteDirectory($fullPath);
        }

        return $disk->delete($fullPath);
    }
}
