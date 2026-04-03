<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DeleteUserAction
{
    /**
     * 刪除會員 (此處為實體刪除，若未來需要保留紀錄可改為 SoftDeletes)
     */
    public function execute(User $user): void
    {
        if (Auth::id() === $user->id) {
            throw new \Exception('您無法刪除自己的帳號。');
        }

        // 若有上傳頭像，應一併刪除實體檔案
        if ($user->avatar_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar_path);
        }

        $user->delete();
    }
}
