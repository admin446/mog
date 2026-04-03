<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Signage;

use App\Actions\Signage\PairDeviceAction;
use App\Actions\Signage\UpdateDeviceAction;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function index(): View
    {
        $devices = Device::with('group')->latest()->paginate(15);
        return view('admin.signage.devices.index', compact('devices'));
    }

    public function create(): View
    {
        // 載入所有群組供下拉選單使用
        $groups = DeviceGroup::all();
        return view('admin.signage.devices.create', compact('groups'));
    }

    public function store(Request $request, PairDeviceAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'pairing_code' => ['required', 'string', 'size:8', 'unique:devices,pairing_code'],
            'name' => ['required', 'string', 'max:255'],
            'group_id' => ['nullable', 'exists:device_groups,id'],
        ], [
            'pairing_code.unique' => '這組配對碼已經被綁定過，請檢查設備畫面。',
            'pairing_code.size' => '配對碼必須剛好是 8 個字元。',
        ]);

        $action->execute($validated);

        return redirect()->route('admin.signage.devices.index')
            ->with('success', '設備配對成功！畫面將於數秒內自動同步。');
    }

    /**
     * 顯示編輯設備頁面
     */
    public function edit(Device $device): View
    {
        $groups = DeviceGroup::all();
        return view('admin.signage.devices.edit', compact('device', 'groups'));
    }

    /**
     * 執行更新設備
     */
    public function update(Request $request, Device $device, UpdateDeviceAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'group_id' => ['nullable', 'exists:device_groups,id'],
        ]);

        $action->execute($device, $validated);

        // 遵循 MOG 規範使用 Bootstrap Toast 通知
        return redirect()->route('admin.signage.devices.index')
            ->with('success', "設備 「{$device->name}」 配置已更新。");
    }

    /**
     * 移除設備綁定
     */
    public function destroy(Device $device): RedirectResponse
    {
        $deviceName = $device->name;
        $device->delete();

        return redirect()->route('admin.signage.devices.index')
            ->with('success', "設備 「{$deviceName}」 已成功移除綁定。");
    }
}
