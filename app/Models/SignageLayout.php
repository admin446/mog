<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SignageLayout extends Model
{
    protected $fillable = [
        'name',
        'resolution',
        'schema',
    ];

    protected function casts(): array
    {
        return [
            'schema' => 'array', // 自動將 JSON 轉為 PHP Array
        ];
    }

    public function groups(): HasMany
    {
        return $this->hasMany(DeviceGroup::class, 'layout_id');
    }
}
