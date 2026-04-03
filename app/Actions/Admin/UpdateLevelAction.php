<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Models\Level;

class UpdateLevelAction
{
    public function execute(Level $level, array $data): Level
    {
        $level->update($data);

        // 異動後清除快取
        Level::flushCache();

        return $level;
    }
}
