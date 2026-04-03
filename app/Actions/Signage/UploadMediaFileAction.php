<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadMediaFileAction
{
    public function execute(string $currentPath, UploadedFile $file): string
    {
        $basePath = 'signage/media';
        $targetPath = $currentPath ? $basePath . '/' . $currentPath : $basePath;

        // 取得原始檔名（包含中文）
        $originalName = $file->getClientOriginalName();

        // 簡單清理檔名：移除可能導致路徑問題的特殊字元，但保留中文
        $safeName = preg_replace('/[^\x{4e00}-\x{9fa5}a-zA-Z0-9_\-\.]/u', '_', $originalName);


        // 執行儲存
        return $file->storeAs($targetPath, $safeName, 'public');
    }
}
