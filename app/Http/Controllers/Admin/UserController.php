<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\DeleteUserAction;
use App\Actions\Admin\SyncUserRolesAction;
use App\Actions\Admin\ToggleUserStatusAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * 顯示會員列表
     */
    public function index(): View
    {
        // 抓取會員並預載入 roles，以每頁 15 筆進行分頁
        $users = User::with('roles')->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * 顯示編輯會員頁面 (指派角色等)
     */
    public function edit(User $user): \Illuminate\View\View
    {
        // 預載入該會員目前的角色
        $user->load('roles');

        // 抓取所有可用角色供表單選擇
        $roles = \Spatie\Permission\Models\Role::all();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * 切換會員狀態
     */
    public function toggleStatus(User $user, ToggleUserStatusAction $action): RedirectResponse
    {
        try {
            $action->execute($user);
            return back()->with('toast_success', '會員狀態已更新。');
        } catch (\Exception $e) {
            return back()->with('swal_error', $e->getMessage());
        }
    }

    /**
     * 後台：管理員更新會員的所有資料
     */
    public function update(\Illuminate\Http\Request $request, \App\Models\User $user): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'unique:users,email,' . $user->id],
            'password'     => ['nullable', 'string', 'min:8'], // 不輸入就不改
            'phone'        => ['nullable', 'string', 'regex:/^09\d{8}$/'],
            'real_name'    => ['nullable', 'string', 'max:255'],
            'gender'       => ['nullable', 'string', 'in:male,female,other'],
            'birthday'     => ['nullable', 'date'],
            'zip_code'     => ['nullable', 'string', 'max:20'],
            'address'      => ['nullable', 'string', 'max:255'],
            'school'       => ['nullable', 'string', 'max:255'],
            'social_links' => ['nullable', 'array'],
        ]);

        // 如果管理員有輸入密碼，才進行加密與更新
        if (!empty($validated['password'])) {
            $validated['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // 更新會員資料
        $user->update($validated);

        return back()->with('toast_success', '會員資料已成功更新！');
    }

    /**
     * 更新會員角色
     */
    public function updateRoles(Request $request, User $user, SyncUserRolesAction $action): RedirectResponse
    {
        $request->validate([
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        try {
            // 如果沒有勾選任何角色，預設給空陣列
            $action->execute($user, $request->input('roles', []));
            return back()->with('toast_success', '角色指派成功！');
        } catch (\Exception $e) {
            return back()->with('swal_error', $e->getMessage());
        }
    }

    /**
     * 刪除會員
     */
    public function destroy(User $user, DeleteUserAction $action): RedirectResponse
    {
        try {
            $action->execute($user);
            return back()->with('swal_success', '會員已成功刪除。'); // 這裡使用 swal_success 顯示明顯的完成提示
        } catch (\Exception $e) {
            return back()->with('swal_error', $e->getMessage());
        }
    }
}
