<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SyncUserRolesAction
{
    /**
     * 同步會員的後台角色
     */
    public function execute(User $user, array $roles): void
    {
        if (Auth::id() === $user->id && !in_array('Super Admin', $roles)) {
            throw new \Exception('為防止系統失去控制，您無法移除自己的 Super Admin 權限。');
        }

        // 使用 Spatie 提供的 syncRoles 方法，自動處理新增與刪除
        $user->syncRoles($roles);
    }
}
