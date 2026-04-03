<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\Device;

class PairDeviceAction
{
    /**
     * 執行設備配對與建立
     * @param array<string, mixed> $data
     */
    public function execute(array $data): Device
    {
        // 實務上，配對碼可能會由設備端透過 API 先寫入一張暫存表或直接生成未綁定記錄。
        // 這裡我們先以直接建立一筆記錄作為示範，並寫入名稱與群組。
        return Device::create([
            'pairing_code' => $data['pairing_code'],
            'name' => $data['name'],
            'group_id' => $data['group_id'] ?? null,
            'is_online' => false, // 剛配對完，等設備連上 WebSocket 才轉 true
        ]);
    }
}
