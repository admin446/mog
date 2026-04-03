<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use Spatie\Permission\Models\Role;

class CreateRoleAction
{
    /**
     * 建立新角色並賦予權限
     */
    public function execute(string $name, array $permissions = []): Role
    {
        $role = Role::create(['name' => $name]);

        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        return $role;
    }
}
