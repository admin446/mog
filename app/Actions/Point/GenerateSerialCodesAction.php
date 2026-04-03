<?php

declare(strict_types=1);

namespace App\Actions\Point;

use App\Models\PointSerialCode;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GenerateSerialCodesAction
{
    /**
     * 批次產生點數序號
     *
     * @param int $quantity 產生數量
     * @param int $points 每組序號的面額
     * @param string|null $expiresAt 到期日 (Y-m-d H:i:s)
     * @return int 回傳成功產生的數量
     */
    public function execute(int $quantity, int $points, ?string $expiresAt = null): int
    {
        $codesToInsert = [];
        $now = Carbon::now();

        // 產生指定數量的序號
        for ($i = 0; $i < $quantity; $i++) {
            $codesToInsert[] = [
                'code'       => $this->generateUniqueCode(),
                'points'     => $points,
                'is_used'    => false,
                'expires_at' => $expiresAt ? Carbon::parse($expiresAt) : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 為了避免數量過大導致記憶體不足，將陣列切塊 (每 500 筆寫入一次)
        $chunks = array_chunk($codesToInsert, 500);
        $insertedCount = 0;

        foreach ($chunks as $chunk) {
            // 使用 insertOrIgnore 避免極低機率的序號重複導致 SQL 錯誤
            $insertedCount += PointSerialCode::insertOrIgnore($chunk);
        }

        return $insertedCount;
    }

    /**
     * 產生格式化的隨機序號 (例如：MOS-A1B2-C3D4)
     */
    private function generateUniqueCode(): string
    {
        // 產生 8 碼大寫英數隨機字串
        $randomString = strtoupper(Str::random(8));

        // 切割成兩段，加上前綴 MOS-
        $part1 = substr($randomString, 0, 4);
        $part2 = substr($randomString, 4, 4);

        return "MOS-{$part1}-{$part2}";
    }
}
