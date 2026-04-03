<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Device extends Model
{
    protected $fillable = [
        'group_id',
        'name',
        'pairing_code',
        'is_online',
        'last_heartbeat_at',
    ];

    protected function casts(): array
    {
        return [
            'is_online' => 'boolean',
            'last_heartbeat_at' => 'datetime',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(DeviceGroup::class, 'group_id');
    }

    /**
     * 取得該設備專屬的看板排程
     */
    public function schedules()
    {
        return $this->morphMany(SignageSchedule::class, 'schedulable');
    }
}
