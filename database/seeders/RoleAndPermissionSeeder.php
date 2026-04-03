<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 每次執行 Seeder 前，清除 Spatie 的快取，避免抓到舊資料
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. 建立基本權限 (未來有新功能可以再加)
        $permissions = [
            '檢視會員',
            '編輯會員',
            '刪除會員',
            '管理權限',
            '管理點數',
            '管理店家',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. 建立角色並賦予權限

        // 一般會員 (Member) - 剛註冊的預設身份
        Role::firstOrCreate(['name' => 'Member']);

        // 店長 (Store Manager) - 給予店家與點數管理權限
        $storeManager = Role::firstOrCreate(['name' => 'Store Manager']);
        $storeManager->givePermissionTo(['檢視會員', '管理點數', '管理店家']);

        // 系統管理員 (Super Admin) - 這裡不需要特別賦予權限，我們等下會用 Gate 攔截讓他擁有所有權限
        Role::firstOrCreate(['name' => 'Super Admin']);
    }
}
