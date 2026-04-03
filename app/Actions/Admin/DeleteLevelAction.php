<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Models\Level;

class DeleteLevelAction
{
    public function execute(Level $level): void
    {
        // 防呆：如果有會員還在這個等級，不允許直接刪除
        if ($level->users()->exists()) {
            throw new \Exception('無法刪除此等級，因為目前仍有會員屬於此等級。請先將會員轉移至其他等級。');
        }

        $level->delete();

        // 異動後清除快取
        Level::flushCache();
    }
}
