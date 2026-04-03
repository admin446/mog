<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Signage;

use App\Actions\Signage\CreateDeviceGroupAction;
use App\Actions\Signage\DeleteDeviceGroupAction;
use App\Http\Controllers\Controller;
use App\Models\DeviceGroup;
use App\Models\SignageLayout;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeviceGroupController extends Controller
{
    public function index(): View
    {
        // 預先載入關聯以避免 N+1 查詢問題
        $groups = DeviceGroup::with(['store', 'layout'])->paginate(15);
        return view('admin.signage.groups.index', compact('groups'));
    }

    public function create(): View
    {
        $stores = Store::all();
        $layouts = SignageLayout::all();
        return view('admin.signage.groups.create', compact('stores', 'layouts'));
    }

    public function store(Request $request, CreateDeviceGroupAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'layout_id' => ['required', 'exists:signage_layouts,id'],
            'store_id' => ['nullable', 'exists:stores,id'],
            'description' => ['nullable', 'string'],
        ]);

        $action->execute($validated);

        // 使用 Bootstrap Toast 規範的成功提示
        return redirect()->route('admin.signage.groups.index')
            ->with('success', '設備群組建立成功！');
    }

    public function edit(DeviceGroup $group): View
    {
        $stores = Store::all();
        $layouts = SignageLayout::all();

        return view('admin.signage.groups.edit', compact('group', 'stores', 'layouts'));
    }

    public function update(Request $request, DeviceGroup $group, \App\Actions\Signage\UpdateDeviceGroupAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'layout_id' => ['required', 'exists:signage_layouts,id'],
            'store_id' => ['nullable', 'exists:stores,id'],
            'description' => ['nullable', 'string'],
        ]);

        $action->execute($group, $validated);

        return redirect()->route('admin.signage.groups.index')
            ->with('success', '設備群組更新成功！');
    }

    public function destroy(DeviceGroup $group, DeleteDeviceGroupAction $action): RedirectResponse
    {
        $action->execute($group);

        return redirect()->route('admin.signage.groups.index')
            ->with('success', '設備群組已刪除。');
    }
}
