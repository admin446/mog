<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Actions\User\ManageTwoFactorAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TwoFactorController extends Controller
{
    /**
     * 處理啟用 2FA 的請求
     */
    public function enable(Request $request, ManageTwoFactorAction $action): RedirectResponse
    {
        $request->validate([
            'secret' => ['required', 'string'],
            'otp'    => ['required', 'string', 'size:6'],
        ]);

        $success = $action->verifyAndEnable(
            $request->user(),
            $request->secret,
            $request->otp
        );

        if (! $success) {
            return back()->with('swal_error', '驗證碼錯誤，請重新輸入 Authenticator 上的 6 位數代碼。');
        }

        // 成功啟用後，清除 Session 中的暫存 Secret
        $request->session()->forget('2fa_setup_secret');

        return back()->with('swal_success', '二因素認證 (2FA) 已成功啟用！您的帳號現在更安全了。');
    }

    /**
     * 處理停用 2FA 的請求
     */
    public function disable(Request $request, ManageTwoFactorAction $action): RedirectResponse
    {
        $action->disable($request->user());

        return back()->with('toast_success', '二因素認證已停用。');
    }
}
