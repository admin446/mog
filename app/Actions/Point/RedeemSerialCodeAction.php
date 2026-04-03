<?php

declare(strict_types=1);

namespace App\Actions\Point;

use App\Models\PointSerialCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Exception;

class RedeemSerialCodeAction
{
    public function __construct(
        private readonly ModifyWalletBalanceAction $modifyWalletBalanceAction
    ) {}

    /**
     * 執行序號兌換邏輯
     * * @throws Exception 序號無效或已被使用時拋出
     */
    public function execute(User $user, string $code): void
    {
        DB::transaction(function () use ($user, $code) {

            // 悲觀鎖：鎖定這組序號，防止同一瞬間被兩次請求同時讀取
            $serialCode = PointSerialCode::where('code', $code)->lockForUpdate()->first();

            // 1. 檢查序號是否存在
            if (! $serialCode) {
                throw new Exception('找不到此兌換序號，請確認輸入是否正確。');
            }

            // 2. 檢查是否已被使用
            if ($serialCode->is_used) {
                throw new Exception('此兌換序號已被使用過了喔！');
            }

            // 3. 檢查是否已過期
            if ($serialCode->expires_at && $serialCode->expires_at->isPast()) {
                throw new Exception('此兌換序號已經超過使用期限。');
            }

            // 確保會員擁有錢包 (防呆：若是舊會員還沒有錢包，自動建立一個 0 元的)
            $wallet = $user->wallet()->firstOrCreate([], ['balance' => 0]);

            // 4. 呼叫點數異動中心加值
            $this->modifyWalletBalanceAction->execute(
                wallet: $wallet,
                amount: $serialCode->points,
                type: 'top_up',
                channel: 'serial_code',
                description: "點數卡/序號兌換 (序號: {$serialCode->code})",
                reference: $serialCode
            );

            // 5. 將序號標記為已使用
            $serialCode->update([
                'is_used' => true,
                'used_by' => $user->id,
                'used_at' => now(),
            ]);

        });
    }
}
