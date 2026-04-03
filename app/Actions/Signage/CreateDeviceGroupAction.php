<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\DeviceGroup;

class CreateDeviceGroupAction
{
    /**
     * 執行建立設備群組
     * * @param array<string, mixed> $data
     */
    public function execute(array $data): DeviceGroup
    {
        return DeviceGroup::create([
            'name' => $data['name'],
            'layout_id' => $data['layout_id'],
            'store_id' => $data['store_id'] ?? null,
            'description' => $data['description'] ?? null,
        ]);
    }
}
