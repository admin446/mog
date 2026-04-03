<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Actions\User\UpdateProfileAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * 顯示編輯個人資料頁面
     */
    public function edit(Request $request, \App\Actions\User\ManageTwoFactorAction $twoFactorAction): \Illuminate\View\View
    {
        $user = $request->user();
        $qrCodeSvg = null;
        $secret = null;

        // 如果會員還沒啟用 2FA，我們就準備一組新的 Secret 讓他掃描
        if (! $user->two_factor_secret) {
            // 從 Session 拿取或產生新的，避免重新整理畫面時 QR Code 一直變
            $secret = $request->session()->get('2fa_setup_secret', $twoFactorAction->generateSecret());
            $request->session()->put('2fa_setup_secret', $secret);

            $qrCodeUrl = $twoFactorAction->getQRCodeUrl($user->email, $secret);

            // 產生 SVG 格式的 QR Code
            /** @var \SimpleSoftwareIO\QrCode\Generator $qrcode */
            $qrcode = \SimpleSoftwareIO\QrCode\Facades\QrCode::getFacadeRoot();
            $qrCodeSvg = $qrcode->format('svg')
                ->size(200)
                ->margin(1)
                ->generate($qrCodeUrl);
        }

        return view('profile.edit', [
            'user'      => $user,
            'secret'    => $secret,
            'qrCodeSvg' => $qrCodeSvg,
        ]);
    }

    /**
     * 處理更新請求
     */
    public function update(Request $request, UpdateProfileAction $action): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'avatar'   => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,gif,webp,heic', 'max:5120'], // 限制 5MB
            'real_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^09\d{8}$/'],
            'gender' => ['nullable', 'string', 'in:male,female,other'],
            'birthday' => ['nullable', 'date', 'before:today'],
            'zip_code' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'school' => ['nullable', 'string', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.instagram' => ['nullable', 'string', 'max:255'],
            'social_links.facebook' => ['nullable', 'string', 'max:255'],
            'social_links.line' => ['nullable', 'string', 'max:255'],
        ], [
            // 自訂錯誤訊息，讓使用者清楚知道格式要求
            'phone.regex' => '手機號碼格式錯誤，請輸入 09 開頭的 10 位數字。',
        ]);

        $action->execute($user, $validated, $request->file('avatar'));

        return back()->with('toast_success', '個人資料已成功更新！');
    }
}
