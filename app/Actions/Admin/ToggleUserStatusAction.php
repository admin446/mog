<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ToggleUserStatusAction
{
    /**
     * 切換會員的停權/啟用狀態
     */
    public function execute(User $user): void
    {
        // 為了安全起見，不允許管理員停權自己
        if (Auth::id() === $user->id) {
            throw new \Exception('您無法停權自己的帳號。');
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);
    }
}
