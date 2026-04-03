<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Actions\Point\RedeemSerialCodeAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PointController extends Controller
{
    /**
     * 顯示序號兌換頁面
     */
    public function showRedeemForm(Request $request): View
    {
        // 取得會員目前的錢包餘額，讓畫面上可以顯示
        $wallet = $request->user()->wallet()->firstOrCreate([], ['balance' => 0]);

        // 取得該會員錢包中，管道為 'serial_code' 的異動紀錄
        // 假設您的 ModifyWalletBalanceAction 是寫入 walletLogs 關聯
        $logs = $wallet->logs() // 或是 $wallet->transactions()，視您的模型名稱而定
            ->where('channel', 'serial_code')
            ->latest()
            ->paginate(10);

        return view('user.points.redeem', compact('wallet', 'logs'));
    }

    /**
     * 處理序號兌換請求
     */
    public function redeem(Request $request, RedeemSerialCodeAction $action): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        try {
            // 將輸入的序號轉為大寫並去除首尾空白，提高容錯率
            $cleanCode = strtoupper(trim($request->code));

            $action->execute($request->user(), $cleanCode);

            // 兌換成功，使用明顯的 SweetAlert2 恭喜玩家
            return back()->with('swal_success', '兌換成功！點數已經安全存入您的錢包中囉！');
        } catch (\Exception $e) {
            // 兌換失敗 (例如已使用、查無此序號)
            return back()->with('swal_error', $e->getMessage())->withInput();
        }
    }
}
