<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use App\Models\Device;
use App\Models\DeviceGroup;
use App\Models\SignageSchedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class ResolveActiveScheduleAction
{
    /**
     * 回傳包含 layout (版型) 與 final_content (最終區塊內容) 的陣列
     */
    public function execute(Device $device): array
    {
        $now = Carbon::now('Asia/Taipei');
        $todayDate = $now->copy()->startOfDay();
        $currentTime = $now->format('H:i:s');
        $currentDayOfWeek = (string) $now->dayOfWeekIso;

        // 1. 抓取所有排程 (排除 50，因為基礎層移到 Device 身上了)
        $schedules = SignageSchedule::with('layout')
            ->where('is_active', true)
            ->where('priority', '<', 50)
            ->where(function (Builder $query) use ($device) {
                $query->where(function ($q) use ($device) {
                    $q->where('schedulable_type', Device::class)->where('schedulable_id', $device->id);
                });
                if (!empty($device->device_group_id)) {
                    $query->orWhere(function ($q) use ($device) {
                        $q->where('schedulable_type', DeviceGroup::class)->where('schedulable_id', $device->device_group_id);
                    });
                }
            })
            ->orderBy('priority', 'asc')
            ->get();

        // 2. 尋找命中的最高優先級排程
        $winningSchedule = null;
        foreach ($schedules as $schedule) {
            if ($schedule->priority === 10) {
                $winningSchedule = $schedule; break;
            } elseif (in_array($schedule->priority, [20, 30]) && $this->isWithinDateRange($schedule, $todayDate) && $this->isWithinTimeRange($schedule, $currentTime)) {
                $winningSchedule = $schedule; break;
            } elseif ($schedule->priority === 40 && $this->isWithinDateRange($schedule, $todayDate) && $this->isWithinTimeRange($schedule, $currentTime) && $this->isDayOfWeekMatch($schedule, $currentDayOfWeek)) {
                $winningSchedule = $schedule; break;
            }
        }

        // --- 核心邏輯：圖層繼承與覆蓋機制 ---

        $deviceBaselineLayout = $device->default_layout_id ? $device->layout : null;
        $deviceBaselineContent = $device->default_content ?? [];

        // 情境 A：沒有任何排程命中 -> 顯示第一層 (Device Baseline)
        if (!$winningSchedule) {
            return [
                'layout' => $deviceBaselineLayout,
                'final_content' => $deviceBaselineContent,
                'source' => 'baseline' // 方便 Debug
            ];
        }

        // 情境 B：命中排程，且為「全換 (Switch Layout)」
        if ($winningSchedule->layout_mode === 'override_layout') {
            return [
                'layout' => $winningSchedule->layout,
                'final_content' => $winningSchedule->region_overrides ?? [],
                'source' => 'schedule_override_full'
            ];
        }

        // 情境 C：命中排程，且為「局部換 (Region Override)」
        // 核心技術：向下繼承設備的 Baseline Layout，並合併 Content
        $mergedContent = array_merge(
            $deviceBaselineContent,
            $winningSchedule->region_overrides ?? [] // 覆蓋：排程有的區塊用排程，排程沒有的保留 Baseline
        );

        return [
            'layout' => $deviceBaselineLayout,
            'final_content' => $mergedContent,
            'source' => 'schedule_override_partial'
        ];
    }

    /**
     * 檢查今天是否落在排程的日期區間內
     */
    private function isWithinDateRange(SignageSchedule $schedule, Carbon $today): bool
    {
        // 若欄位為 null，代表不限制開始或結束日期
        $startDateOk = $schedule->start_date ? $today->greaterThanOrEqualTo($schedule->start_date) : true;
        $endDateOk = $schedule->end_date ? $today->lessThanOrEqualTo($schedule->end_date) : true;

        return $startDateOk && $endDateOk;
    }

    /**
     * 檢查現在是否落在排程的時段內 (例如 08:00:00 ~ 17:00:00)
     */
    private function isWithinTimeRange(SignageSchedule $schedule, string $currentTime): bool
    {
        $startTimeOk = $schedule->start_time ? $currentTime >= $schedule->start_time : true;
        $endTimeOk = $schedule->end_time ? $currentTime <= $schedule->end_time : true;

        return $startTimeOk && $endTimeOk;
    }

    /**
     * 檢查今天星期幾是否有被選中
     */
    private function isDayOfWeekMatch(SignageSchedule $schedule, string $currentDayOfWeek): bool
    {
        // 如果沒設定星期幾，代表每天都播
        if (empty($schedule->weekdays)) {
            return true;
        }

        // $schedule->weekdays 已經在 Model 被 Cast 成了陣列
        return in_array($currentDayOfWeek, $schedule->weekdays);
    }
}
