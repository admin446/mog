<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use Spatie\Permission\Models\Role;

class UpdateRoleAction
{
    /**
     * 更新角色名稱與權限
     */
    public function execute(Role $role, string $name, array $permissions = []): Role
    {
        // 保護機制：絕對不允許修改最高管理員角色的名稱或權限
        if ($role->name === 'Super Admin') {
            throw new \Exception('系統安全限制：不允許修改 Super Admin 的設定。');
        }

        $role->update(['name' => $name]);
        $role->syncPermissions($permissions);

        return $role;
    }
}
