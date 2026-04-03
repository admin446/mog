<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\SignageSchedule;

class DeleteSignageScheduleAction
{
    public function execute(SignageSchedule $schedule): bool
    {
        return $schedule->delete();
    }
}
