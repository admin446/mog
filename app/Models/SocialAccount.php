<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class SocialAccount extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'provider_id',
        'provider_avatar',
    ];

    /**
     * 對應的會員主帳號
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
