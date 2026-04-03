<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\SignageLayout;

class UpdateLayoutAction
{
    /**
     * 執行更新畫布版型
     * @param SignageLayout $layout
     * @param array<string, mixed> $data
     */
    public function execute(SignageLayout $layout, array $data): SignageLayout
    {
        $layout->update([
            'name'       => $data['name'],
            'resolution' => $data['resolution'],
            'schema'     => is_string($data['schema']) ? json_decode($data['schema'], true) : $data['schema'],
        ]);

        return $layout;
    }
}
