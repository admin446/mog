<?php

declare(strict_types=1);

namespace App\Actions\UserCard;

use App\Models\User;
use App\Models\UserCard;
use App\Services\CardDecryptorService;
use Exception;

class BindCardAction
{
    /**
     * 處理手動輸入綁卡 (僅有 20 碼 Access Code)
     */
    public function executeManual(User $user, string $code, ?string $name = null): UserCard
    {
        $accessCode = strtoupper(trim($code));

        $this->checkDuplicate(null, $accessCode);

        return $user->cards()->create([
            'uid' => null, // 手動輸入無法得知 UID
            'access_code' => $accessCode,
            'name' => $name ?? '我的遊戲卡',
        ]);
    }

    /**
     * 處理讀卡機進階綁卡 (包含解密 Raw Block)
     */
    public function executeAdvanced(User $user, string $uid, string $cardType, string $rawBlock, ?string $name = null): UserCard
    {
        $uid = strtoupper(trim($uid));
        $rawBlock = strtoupper(trim($rawBlock));

        $accessCode = null;
        if ($cardType === 'felica') {
            $accessCode = CardDecryptorService::decryptFelicaAic($rawBlock);
        } elseif ($cardType === 'mifare') {
            $accessCode = CardDecryptorService::decryptMifareAime($rawBlock);
        }

        if (!$accessCode) {
            throw new Exception('卡片扇區解析失敗，請確認是否為有效之 Amusement IC 或 Aime 卡。');
        }

        $this->checkDuplicate($uid, $accessCode);

        return $user->cards()->create([
            'uid' => $uid,
            'access_code' => $accessCode,
            'name' => $name ?? '我的遊戲卡',
        ]);
    }

    /**
     * 共用邏輯：檢查卡片是否重複綁定
     */
    private function checkDuplicate(?string $uid, ?string $accessCode): void
    {
        $exists = UserCard::where(function($query) use ($uid, $accessCode) {
            if ($uid) $query->orWhere('uid', $uid);
            if ($accessCode) $query->orWhere('access_code', $accessCode);
        })->exists();

        if ($exists) {
            throw new Exception('此卡片已經被綁定過了！');
        }
    }
}
