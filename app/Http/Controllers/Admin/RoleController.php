<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\CreateRoleAction;
use App\Actions\Admin\DeleteRoleAction;
use App\Actions\Admin\UpdateRoleAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * 顯示角色與權限列表
     */
    public function index(): View
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    /**
     * 顯示新增角色表單
     */
    public function create(): \Illuminate\View\View
    {
        $permissions = \Spatie\Permission\Models\Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * 儲存新角色
     */
    public function store(Request $request, CreateRoleAction $action): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $action->execute($request->name, $request->input('permissions', []));

        return back()->with('toast_success', '角色新增成功！');
    }

    /**
     * 顯示編輯角色表單
     */
    public function edit(\Spatie\Permission\Models\Role $role): \Illuminate\View\View
    {
        // 為了安全，防堵直接輸入網址進入 Super Admin 編輯頁
        if ($role->name === 'Super Admin') {
            abort(403, '系統安全限制：不允許編輯 Super Admin 角色。');
        }

        $permissions = \Spatie\Permission\Models\Permission::all();
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    /**
     * 更新現有角色
     */
    public function update(Request $request, Role $role, UpdateRoleAction $action): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        try {
            $action->execute($role, $request->name, $request->input('permissions', []));
            return back()->with('toast_success', '角色設定已更新！');
        } catch (\Exception $e) {
            return back()->with('swal_error', $e->getMessage());
        }
    }

    /**
     * 刪除角色
     */
    public function destroy(Role $role, DeleteRoleAction $action): RedirectResponse
    {
        try {
            $action->execute($role);
            return back()->with('swal_success', '角色已成功刪除。');
        } catch (\Exception $e) {
            return back()->with('swal_error', $e->getMessage());
        }
    }
}
