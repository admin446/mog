<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $fillable = [
        'name',
        'branch_code',
        'phone',
        'address',
        'description',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * 取得該店家的所有報修紀錄
     */
    public function repairRequests(): HasMany
    {
        return $this->hasMany(RepairRequest::class);
    }
}
