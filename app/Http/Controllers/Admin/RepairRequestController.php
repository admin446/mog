<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Repair\CreateRepairRequestAction;
use App\Actions\Repair\UpdateRepairStatusAction;
use App\Http\Controllers\Controller;
use App\Models\RepairRequest;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepairRequestController extends Controller
{
    /**
     * 後台：檢視所有報修單
     */
    public function index(): View
    {
        // 預載入關聯資料，避免 N+1 查詢問題
        $requests = RepairRequest::with(['store', 'user'])->latest()->paginate(15);
        return view('admin.repairs.index', compact('requests'));
    }

    /**
     * 前/後台：提交報修單
     */
    public function store(Request $request, CreateRepairRequestAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'device_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'file', 'image', 'max:5120'], // 最大 5MB
        ]);

        $action->execute($request->user(), $validated, $request->file('image'));

        return back()->with('toast_success', '報修單已成功送出，我們會盡快處理！');
    }

    /**
     * 後台：檢視單筆報修單詳情與處理畫面
     */
    public function show(RepairRequest $repairRequest): \Illuminate\View\View
    {
        // 確保關聯資料已載入
        $repairRequest->load(['store', 'user']);

        return view('admin.repairs.show', compact('repairRequest'));
    }

    /**
     * 後台：更新報修進度
     */
    public function updateStatus(Request $request, RepairRequest $repairRequest, UpdateRepairStatusAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,rejected'],
            'admin_note' => ['nullable', 'string'],
        ]);

        $action->execute($repairRequest, $validated['status'], $validated['admin_note']);

        return back()->with('toast_success', '報修單狀態已更新！');
    }
}
