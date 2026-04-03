<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairRequest extends Model
{
    protected $fillable = [
        'store_id',
        'user_id',
        'device_name',
        'description',
        'image_path',
        'status',
        'admin_note',
    ];

    /**
     * 所屬店家
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * 通報人
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 取得狀態的中文標籤與 Tabler 顏色
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => ['label' => '待處理', 'color' => 'bg-red'],
            'processing' => ['label' => '處理中', 'color' => 'bg-yellow'],
            'completed' => ['label' => '已完修', 'color' => 'bg-green'],
            'rejected' => ['label' => '已退回', 'color' => 'bg-secondary'],
            default => ['label' => '未知', 'color' => 'bg-dark'],
        };
    }
}
