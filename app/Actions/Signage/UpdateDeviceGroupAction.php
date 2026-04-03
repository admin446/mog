<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\DeviceGroup;

class UpdateDeviceGroupAction
{
    /**
     * 執行更新設備群組
     * @param array<string, mixed> $data
     */
    public function execute(DeviceGroup $group, array $data): DeviceGroup
    {
        $group->update([
            'name' => $data['name'],
            'layout_id' => $data['layout_id'],
            'store_id' => $data['store_id'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        return $group;
    }
}
