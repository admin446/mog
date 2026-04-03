<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    /**
     * 啟用二因素認證 (2FA)
     */
    public function enable(Request $request): RedirectResponse
    {
        $request->validate([
            'secret' => ['required', 'string'],
            'otp'    => ['required', 'string', 'size:6'],
        ]);

        // 使用 app() 容器來抓取實例，這是最保險的作法
        $google2fa = new Google2FA();
        //$google2fa = app('pragmarx.google2fa');

        // 驗證 OTP
        $isValid = $google2fa->verifyKey($request->secret, $request->otp, 1);

        if ($isValid) {
            $request->user()->forceFill([
                'two_factor_secret' => $request->secret,
            ])->save();

            // 成功後清除 Session
            $request->session()->forget('2fa_setup_secret');

            return back()->with('toast_success', '二因素認證 (2FA) 已成功啟用！');
        }

        return back()->with('swal_error', '驗證碼錯誤，請重新確認並輸入。');
    }

    /**
     * 停用二因素認證 (2FA)
     */
    public function disable(Request $request): RedirectResponse
    {
        // 清空會員資料中的金鑰即可停用
        $request->user()->forceFill([
            'two_factor_secret' => null,
        ])->save();

        return back()->with('toast_success', '二因素認證 (2FA) 已成功停用，您的帳號安全性已降低。');
    }
}
