<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CreateMediaDirectoryAction
{
    public function execute(string $currentPath, string $newFolderName): bool
    {
        // 修正：允許中文、英文、數字、底線與減號
        // \x{4e00}-\x{9fa5} 是常見的中文字元範圍
        // /u 代表以 UTF-8 模式處理
        $sanitizedName = preg_replace('/[^\x{4e00}-\x{9fa5}a-zA-Z0-9_\-]/u', '', $newFolderName);

        if (empty($sanitizedName)) {
            throw ValidationException::withMessages(['folder_name' => '資料夾名稱包含不合法字元。']);
        }

        $disk = Storage::disk('public');
        $basePath = 'signage/media';
        $targetPath = $currentPath ? $basePath . '/' . $currentPath . '/' . $sanitizedName : $basePath . '/' . $sanitizedName;

        if ($disk->exists($targetPath)) {
             throw ValidationException::withMessages(['folder_name' => '該資料夾名稱已存在。']);
        }

        return $disk->makeDirectory($targetPath);
    }
}
