<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LoginUserAction;
use App\Actions\Auth\RegisterUserAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * 處理註冊請求
     */
    public function register(Request $request, RegisterUserAction $action): RedirectResponse
    {
        // 1. 驗證表單輸入 (這邊先寫在 Controller，未來也可抽成 FormRequest)
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 2. 呼叫業務邏輯 Action
        $user = $action->execute($validated);

        // 3. 註冊後自動登入
        Auth::login($user);

        // 4. 使用我們建立的 Toast 通知並導向儀表板
        return redirect()->route('dashboard')->with('toast_success', '註冊成功！歡迎加入 Music Of Station！');
    }

    /**
     * 處理登入請求
     */
    public function login(Request $request, LoginUserAction $action): RedirectResponse
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        // 呼叫業務邏輯 Action
        $action->execute($request->email, $request->password, $remember);

        return redirect()->intended('/')->with('toast_success', '登入成功！');
    }

    /**
     * 處理登出請求
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status_callout', '您已成功登出系統。');
    }
}
