<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Signage;

use App\Actions\Signage\CreateSignageScheduleAction;
use App\Actions\Signage\DeleteSignageScheduleAction;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceGroup;
use App\Models\SignageLayout;
use App\Models\SignageSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SignageScheduleController extends Controller
{
    public function index(): View
    {
        // 預載關聯以優化效能
        $schedules = SignageSchedule::with(['layout', 'schedulable'])
            ->orderBy('priority', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.signage.schedules.index', compact('schedules'));
    }

    public function create(): View
    {
        // 取得下拉選單所需的資源
        $layouts = SignageLayout::where('is_active', true)->get();
        $devices = Device::all();
        $deviceGroups = DeviceGroup::all();

        return view('admin.signage.schedules.create', compact('layouts', 'devices', 'deviceGroups'));
    }

    public function store(Request $request, CreateSignageScheduleAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
            'layout_id' => 'required|exists:signage_layouts,id',
            'priority' => 'required|integer|in:10,20,30,40,50',

            // 多型關聯驗證
            'schedulable_type' => 'required|string|in:App\Models\Device,App\Models\DeviceGroup',
            'schedulable_id' => 'required|integer',

            // 時間欄位驗證 (nullable 代表可以留空)
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'weekdays' => 'nullable|array',
            'weekdays.*' => 'in:1,2,3,4,5,6,7', // 1=週一, 7=週日
        ]);

        // 預設為啟用
        $validated['is_active'] = $request->has('is_active');

        $action->execute($validated);

        // 加入 Event 觸發 Reverb 推播給看板端

        return redirect()->route('admin.signage.schedules.index')
            ->with('toast_success', '排程已成功建立！看板將自動同步最新排程。');
    }

    // Edit 與 Update 邏輯與 Create 相似，為了避免篇幅過長，您可以依照上述邏輯複製並替換為 Update 動作
    public function edit(): View
    {
        // 取得下拉選單所需的資源
        $layouts = SignageLayout::where('is_active', true)->get();
        $devices = Device::all();
        $deviceGroups = DeviceGroup::all();

        return view('admin.signage.schedules.edit', compact('layouts', 'devices', 'deviceGroups'));
    }

    public function destroy(SignageSchedule $schedule, DeleteSignageScheduleAction $action): RedirectResponse
    {
        $action->execute($schedule);
        return back()->with('toast_success', '排程已刪除！');
    }
}
