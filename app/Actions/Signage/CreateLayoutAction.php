<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\SignageLayout;

class CreateLayoutAction
{
    /**
     * 執行建立畫布版型
     * @param array<string, mixed> $data
     */
    public function execute(array $data): SignageLayout
    {
        return SignageLayout::create([
            'name'       => $data['name'],
            'resolution' => $data['resolution'],
            // 若前端傳來的是字串 JSON，則進行 decode 確保格式正確後再存入
            'schema'     => is_string($data['schema']) ? json_decode($data['schema'], true) : $data['schema'],
        ]);
    }
}
