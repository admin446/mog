<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use Spatie\Permission\Models\Role;

class DeleteRoleAction
{
    /**
     * 刪除角色
     */
    public function execute(Role $role): void
    {
        if ($role->name === 'Super Admin') {
            throw new \Exception('系統安全限制：不允許刪除 Super Admin 角色。');
        }

        $role->delete();
    }
}
