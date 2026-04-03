<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\DeviceGroup;
use Illuminate\Validation\ValidationException;

class DeleteDeviceGroupAction
{
    /**
     * 執行刪除設備群組
     */
    public function execute(DeviceGroup $group): bool
    {
        // 業務邏輯防護：若群組下還有設備，禁止刪除
        if ($group->devices()->exists()) {
            throw ValidationException::withMessages([
                'group' => '無法刪除！該群組下仍有綁定的設備。請先轉移或移除設備。',
            ]);
        }

        return $group->delete();
    }
}
