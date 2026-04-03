<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;


class Level extends Model
{
    protected $fillable = [
        'name',
        'requirement_points',
        'color_code',
    ];

    /**
     * 取得屬於此等級的所有會員
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * 取得已快取的會員等級清單 (依門檻排序)
     */
    public static function getCachedLevels(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::rememberForever('membership_levels', function () {
            return self::orderBy('requirement_points', 'asc')->get();
        });
    }

    /**
     * 清除等級快取
     */
    public static function flushCache(): void
    {
        Cache::forget('membership_levels');
    }
}
