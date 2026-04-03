<?php

declare(strict_types=1);

namespace App\Actions\UserCard;

use App\Models\UserCard;

class DeleteCardAction
{
    /**
     * 執行解除綁定 (刪除卡片)
     */
    public function execute(UserCard $card): void
    {
        // 未來如果有其他需要連動清除的紀錄 (例如 AIME 伺服器的快取)，可以加在這裡
        $card->delete();
    }
}
