<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\Device;

class UpdateDeviceAction
{
    /**
     * 執行更新設備配置
     * * @param Device $device
     * @param array<string, mixed> $data
     * @return Device
     */
    public function execute(Device $device, array $data): Device
    {
        $device->update([
            'name'     => $data['name'],
            'group_id' => $data['group_id'] ?? null,
        ]);

        return $device;
    }
}
