<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PointLog extends Model
{
    protected $fillable = [
        'wallet_id', 'type','channel' , 'amount',
        'balance_before', 'balance_after',
        'reference_type', 'reference_id', 'description'
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * 取得關聯的來源 (例如：序號實體、訂單實體)
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
