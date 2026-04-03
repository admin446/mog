<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

use Illuminate\Support\Facades\Cache;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'level_id',
        'name',
        'email',
        'password',
        'avatar_path',
        'two_factor_secret',
        'is_active',
        'real_name',
        'gender',
        'birthday',
        'country',
        'zip_code',
        'address',
        'school',
        'social_links',

    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret', // 絕對不能外洩 2FA 密鑰
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'birthday' => 'date',
            'social_links' => 'array',
        ];
    }

    /**
     * 取得會員目前的動態等級
     */
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    /**
     * 取得會員綁定的第三方社群帳號
     */
    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    /**
     * 會員專屬錢包
     */
    public function wallet(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    /**
     * 會員綁定卡片
     */

    public function cards()
    {
        // 一個用戶有多張卡片
        return $this->hasMany(UserCard::class);
    }
}
