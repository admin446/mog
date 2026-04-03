<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PointLog; // 引入您系統中正確的紀錄模型

class UserCard extends Model
{
    protected $fillable = ['user_id', 'uid', 'access_code', 'name'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 取得該卡片的專屬交易紀錄
     */
    public function logs()
    {
        // 這裡對應到 PointLog 表中的 reference_type 與 reference_id
        return $this->morphMany(PointLog::class, 'reference');
    }
}
