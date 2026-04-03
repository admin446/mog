<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Models\Level;

class CreateLevelAction
{
    public function execute(array $data): Level
    {
        $level = Level::create($data);

        // 異動後清除快取
        Level::flushCache();

        return $level;
    }
}
