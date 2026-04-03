<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

class ManageTwoFactorAction
{
    private Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * 產生全新的 Secret Key
     */
    public function generateSecret(): string
    {
        return $this->google2fa->generateSecretKey();
    }

    /**
     * 取得用於產生 QR Code 的專屬 URL
     */
    public function getQRCodeUrl(string $email, string $secret): string
    {
        return $this->google2fa->getQRCodeUrl(
            'Music Of Station',
            $email,
            $secret
        );
    }

    /**
     * 驗證 OTP 並啟用 2FA
     */
    public function verifyAndEnable(User $user, string $secret, string $otp): bool
    {
        // 驗證使用者輸入的 6 位數代碼是否正確
        $isValid = $this->google2fa->verifyKey($secret, $otp);

        if ($isValid) {
            // 驗證成功，將 Secret 寫入資料庫
            $user->update([
                'two_factor_secret' => $secret,
            ]);
            return true;
        }

        return false;
    }

    /**
     * 停用 2FA
     */
    public function disable(User $user): void
    {
        $user->update([
            'two_factor_secret' => null,
        ]);
    }
}
