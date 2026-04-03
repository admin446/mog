<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\SignageSchedule;

class CreateSignageScheduleAction
{
    /**
     * 建立新的看板排程
     */
    public function execute(array $validatedData): SignageSchedule
    {
        // 針對不同優先級，進行資料清理 (防呆機制)
        // 避免前端惡意送出不符合優先級的時間資料
        $priority = (int) $validatedData['priority'];

        if ($priority === 10 || $priority === 50) {
            // 緊急與預設排程：清空所有時間限制
            $validatedData['start_date'] = null;
            $validatedData['end_date'] = null;
            $validatedData['start_time'] = null;
            $validatedData['end_time'] = null;
            $validatedData['weekdays'] = null;
        } elseif ($priority === 20) {
            // 當日插播：強制日期為今天，且清空週期
            $validatedData['start_date'] = now('Asia/Taipei')->toDateString();
            $validatedData['end_date'] = now('Asia/Taipei')->toDateString();
            $validatedData['weekdays'] = null;
        } elseif ($priority === 30) {
            // 預約插播：清空週期
            $validatedData['weekdays'] = null;
        }

        // 確保 weekdays 是陣列 (如果是 null，Laravel 寫入 JSON 欄位時會處理)
        return SignageSchedule::create($validatedData);
    }
}
