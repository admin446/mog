<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RenameMediaAction
{
    public function execute(string $oldPath, string $newName, string $type): bool
    {
        $disk = Storage::disk('public');
        $basePath = 'signage/media';

        // 清理新名稱 (保留中文、英數、底線、減號與小數點)
        $safeName = preg_replace('/[^\x{4e00}-\x{9fa5}a-zA-Z0-9_\-\.]/u', '_', $newName);
        if (empty($safeName)) {
            throw ValidationException::withMessages(['new_name' => '名稱包含不合法字元']);
        }

        $fullOldPath = $basePath . '/' . $oldPath;
        $parentDir = dirname($fullOldPath);
        $fullNewPath = $parentDir . '/' . $safeName;

        if (!$disk->exists($fullOldPath)) {
            throw ValidationException::withMessages(['old_path' => '找不到原始檔案或目錄']);
        }
        if ($disk->exists($fullNewPath)) {
            throw ValidationException::withMessages(['new_name' => '目標名稱已存在，請更換名稱']);
        }

        return $disk->move($fullOldPath, $fullNewPath);
    }
}
