<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 必須先建立角色與權限，再建立帳號 (因為帳號需要綁定角色)
        $this->call([
            RoleAndPermissionSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
