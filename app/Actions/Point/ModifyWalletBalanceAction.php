<?php

declare(strict_types=1);

namespace App\Actions\Point;

use App\Models\PointLog;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Exception;

class ModifyWalletBalanceAction
{
    /**
     * 執行錢包點數異動 (具備高併發悲觀鎖防護)
     *
     * @param Wallet $wallet      要異動的錢包
     * @param int $amount         異動數量 (正數增加，負數扣除)
     * @param string $type        類型 (top_up, deduct)
     * @param string $channel     來源通路 (cash_machine, online_store 等)
     * @param string $description 交易明細說明
     * @param object|null $reference 關聯來源實體
     */
    public function execute(
        Wallet $wallet,
        int $amount,
        string $type,
        string $channel,
        string $description,
        ?object $reference = null
    ): PointLog {
        if ($amount === 0) {
            throw new Exception('異動點數不可為 0。');
        }

        return DB::transaction(function () use ($wallet, $amount, $type, $channel, $description, $reference) {

            // 🔒 悲觀鎖：鎖定錢包，防止併發重複扣款
            $lockedWallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

            $balanceBefore = $lockedWallet->balance;
            $balanceAfter = $balanceBefore + $amount;

            if ($amount < 0 && $balanceAfter < 0) {
                throw new Exception('錢包餘額不足，無法完成此筆扣款交易。');
            }

            $lockedWallet->balance = $balanceAfter;
            $lockedWallet->save();

            $logData = [
                'wallet_id'      => $lockedWallet->id,
                'type'           => $type,
                'channel'        => $channel, // 寫入通路
                'amount'         => $amount,
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceAfter,
                'description'    => $description,
            ];

            if ($reference) {
                $logData['reference_type'] = get_class($reference);
                $logData['reference_id'] = $reference->id;
            }

            return PointLog::create($logData);
        });
    }
}
