<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceGroup extends Model
{
    protected $fillable = [
        'store_id',
        'layout_id',
        'name',
        'description',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function layout(): BelongsTo
    {
        return $this->belongsTo(SignageLayout::class, 'layout_id');
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class, 'group_id');
    }

    /**
     * 取得該設備群組的看板排程
     */
    public function schedules()
    {
        return $this->morphMany(SignageSchedule::class, 'schedulable');
    }
}
