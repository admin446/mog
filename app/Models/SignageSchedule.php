<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SignageSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
        'layout_id',
        'schedulable_type',
        'schedulable_id',
        'priority',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'weekdays',
    ];

    /**
     * 屬性型別轉換 (Attribute Casting)
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'priority' => 'integer',
            'weekdays' => 'array', // 將 JSON 字串自動轉為 PHP Array
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * 關聯：取得該排程綁定的版型 (Layout)
     */
    public function layout(): BelongsTo
    {
        return $this->belongsTo(SignageLayout::class, 'layout_id');
    }

    /**
     * 多型關聯：取得綁定對象 (Device 或 DeviceGroup)
     */
    public function schedulable(): MorphTo
    {
        return $this->morphTo();
    }
}
