<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Actions\Repair\CreateRepairRequestAction;
use App\Http\Controllers\Controller;
use App\Models\RepairRequest;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepairController extends Controller
{
    /**
     * 顯示會員個人的報修紀錄列表
     */
    public function index(Request $request): View
    {
        $repairs = RepairRequest::with('store')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('user.repairs.index', compact('repairs'));
    }

    /**
     * 顯示新增報修單表單
     */
    public function create(): View
    {
        // 只抓取營業中的店家供會員選擇
        $stores = Store::where('is_active', true)->get();
        return view('user.repairs.create', compact('stores'));
    }

    /**
     * 處理報修單送出
     */
    public function store(Request $request, CreateRepairRequestAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'device_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            // 放寬驗證條件支援影片 (最大 100MB)
            'media' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/heic,video/mp4,video/quicktime', 'max:102400'],
        ], [
            'media.max' => '照片或影片大小不能超過 100MB。',
            'media.mimetypes' => '僅支援 JPG, PNG, HEIC 圖片，或 MP4, MOV 影片格式。',
        ]);

        $action->execute($request->user(), $validated, $request->file('media'));

        // 送出後導回個人報修紀錄頁面
        return redirect()->route('user.repairs.index')->with('toast_success', '報修單已成功送出！');
    }
}
