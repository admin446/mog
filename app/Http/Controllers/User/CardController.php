<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Actions\UserCard\BindCardAction;
use App\Actions\UserCard\DeleteCardAction;
use App\Models\UserCard;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;


use Exception;

class CardController extends Controller
{
    /**
     * 1. 列表頁：僅顯示已綁定的卡片狀態
     */
    public function index(Request $request): View
    {
        $cards = $request->user()->cards()->latest()->get();
        return view('user.cards.index', compact('cards'));
    }

    /**
     * 2. 手動綁定頁：純表單輸入
     */
    public function createManual(): View
    {
        return view('user.cards.create_manual');
    }

    /**
     * 3. 讀卡機綁定頁：進階硬體感應
     */
    public function createAdvanced(): View
    {
        return view('user.cards.create_advanced');
    }

    /**
     * 處理手動提交 (POST)
     */
    public function storeManual(Request $request, BindCardAction $action): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:20'],
            'name' => ['nullable', 'string', 'max:50'],
        ]);

        try {
            $action->executeManual($request->user(), $request->code, $request->name);
            return redirect()->route('user.cards.index')->with('swal_success', '卡片手動綁定成功！');
        } catch (Exception $e) {
            return back()->withInput()->with('swal_error', $e->getMessage());
        }
    }

    /**
     * 處理讀卡機提交
     */
    public function storeAdvanced(Request $request, BindCardAction $action): JsonResponse
    {
        // 接收前端丟過來的加密原始資料
        $request->validate([
            'uid' => ['required', 'string', 'size:16'],
            'card_type' => ['required', 'in:felica,mifare'],
            'raw_block' => ['required', 'string', 'size:32'], // 16 bytes = 32字元
            'name' => ['nullable', 'string', 'max:50'],
        ]);

        try {
            $card = $action->executeAdvanced($request->user(), $request->uid, $request->card_type, $request->raw_block, $request->name);
            return response()->json(['success' => true, 'message' => '感應綁卡成功！', 'data' => $card]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * 解除綁定卡片
     */
    public function destroy(Request $request, UserCard $userCard, DeleteCardAction $action): RedirectResponse
    {
        // 安全性檢查：確保只能刪除自己的卡片
        if ($request->user()->id !== $userCard->user_id) {
            abort(403, '您無權限操作此卡片。');
        }

        try {
            $action->execute($userCard);
            return back()->with('swal_success', '卡片已成功解除綁定！');
        } catch (Exception $e) {
            return back()->with('swal_error', '解除綁定失敗：' . $e->getMessage());
        }
    }
}
