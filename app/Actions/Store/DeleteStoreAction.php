<?php

declare(strict_types=1);

namespace App\Actions\Store;

use App\Models\Store;
use Illuminate\Support\Facades\Storage;

class DeleteStoreAction
{
    public function execute(Store $store): void
    {
        // 檢查是否有未完成的報修單，避免誤刪營業中的重要資料
        if ($store->repairRequests()->whereIn('status', ['pending', 'processing'])->exists()) {
            throw new \Exception('該店家還有尚未處理完成的報修單，無法刪除！');
        }

        if ($store->image_path && Storage::disk('public')->exists($store->image_path)) {
            Storage::disk('public')->delete($store->image_path);
        }

        $store->delete();
    }
}
