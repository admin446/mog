<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // 確認是否已存在，避免重複建立
        $admin = User::firstOrCreate(
            ['email' => 'admin@musicofstation.com'], // 您的管理員信箱
            [
                'name' => '系統最高管理員',
                'password' => Hash::make('password123'), // 預設密碼，登入後請務必修改
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // 將此帳號指派為最高管理員角色
        $admin->assignRole('Super Admin');
    }
}
