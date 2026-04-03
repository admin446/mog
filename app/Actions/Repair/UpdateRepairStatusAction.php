<?php

declare(strict_types=1);

namespace App\Actions\Repair;

use App\Models\RepairRequest;

class UpdateRepairStatusAction
{
    public function execute(RepairRequest $repairRequest, string $status, ?string $adminNote = null): RepairRequest
    {
        $repairRequest->update([
            'status' => $status,
            'admin_note' => $adminNote,
        ]);

        return $repairRequest;
    }
}
