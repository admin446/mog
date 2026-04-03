<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginUserAction
{
    /**
     * 執行會員登入邏輯
     */
    public function execute(string $email, string $password, bool $remember = false): bool
    {
        // 嘗試登入，並加入 is_active = true 的條件，確保停權帳號無法登入
        $credentials = [
            'email'     => $email,
            'password'  => $password,
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials, $remember)) {
            // 登入失敗，拋出驗證例外，Laravel 會自動導回上一頁並帶上錯誤訊息
            throw ValidationException::withMessages([
                'email' => '您輸入的帳號或密碼有誤，或帳號已被停權。',
            ]);
        }

        // 防禦 Session Fixation 攻擊，重新產生 Session ID
        session()->regenerate();

        return true;
    }
}
