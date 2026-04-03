<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterUserAction
{
    /**
     * 執行會員註冊邏輯
     *
     * @param array $data 包含 name, email, password 的驗證後陣列
     */
    public function execute(array $data): User
    {
        return DB::transaction(function () use ($data) {
            // 1. 建立會員實體
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                // level_id 預設為 null，等待後續達成門檻才升級
            ]);

            // 2. 賦予預設群組角色 (假設您之後會在資料庫建立一個名為 'Member' 的基礎角色)
            // 若目前尚未建立 Role 資料，這行可先註解掉，未來再打開
            // $user->assignRole('Member');

            return $user;
        });
    }
}
