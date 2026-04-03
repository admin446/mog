<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Point\GenerateSerialCodesAction;
use App\Http\Controllers\Controller;
use App\Models\PointSerialCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PointSerialCodeController extends Controller
{
    /**
     * 顯示序號列表
     */
    public function index(Request $request): View
    {
        // 支援簡單的狀態過濾 (全部 / 待使用 / 已使用)
        $status = $request->query('status', 'all');

        $query = PointSerialCode::with('user')->latest();

        if ($status === 'unused') {
            $query->where('is_used', false);
        } elseif ($status === 'used') {
            $query->where('is_used', true);
        }

        // 因為序號可能很多，每頁顯示 20 筆
        $serialCodes = $query->paginate(20)->appends(['status' => $status]);

        return view('admin.points.serial-codes.index', compact('serialCodes', 'status'));
    }

    /**
     * 顯示批次產生表單
     */
    public function create(): View
    {
        return view('admin.points.serial-codes.create');
    }

    /**
     * 處理批次產生請求
     */
    public function store(Request $request, GenerateSerialCodesAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'quantity'   => ['required', 'integer', 'min:1', 'max:1000'], // 限制一次最多產 1000 組
            'points'     => ['required', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date', 'after:today'],
        ]);

        $count = $action->execute(
            (int) $validated['quantity'],
            (int) $validated['points'],
            $validated['expires_at']
        );

        return redirect()->route('admin.serial-codes.index')
            ->with('swal_success', "成功產生了 {$count} 組序號！");
    }

    /**
     * 刪除特定序號 (僅允許刪除未使用過的)
     */
    public function destroy(PointSerialCode $serialCode): RedirectResponse
    {
        if ($serialCode->is_used) {
            return back()->with('swal_error', '無法刪除已被兌換的序號。');
        }

        $serialCode->delete();

        return back()->with('toast_success', '序號已刪除。');
    }
}
