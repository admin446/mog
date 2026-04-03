<?php

namespace App\Services;

class AimeConverter
{
    /**
     * AIME 系統使用的標準 AES 密鑰 (16 bytes)
     */
    private const AES_KEY = "SegaChunsoftProjectZero"; // 實務上取前 16 字元

    /**
     * 將 20 位 Access Code 轉換回 16 碼 UID (Hex)
     * * @param string $accessCode 20位數字
     * @return string|null 16位十六進位 UID
     */
    public static function accessCodeToUid(string $accessCode): ?string
    {
        if (strlen($accessCode) !== 20 || !is_numeric($accessCode)) {
            return null;
        }

        // 1. 將 20 位數字字串轉換為 10 bytes 數據 (每兩位數字為一個 byte)
        $data = "";
        for ($i = 0; $i < 20; $i += 2) {
            $data .= chr((int)substr($accessCode, $i, 2));
        }

        // 2. 準備 AES 密鑰 (16 bytes)
        $key = substr(self::AES_KEY, 0, 16);

        // 3. 使用 AES-128-ECB 進行解密
        // 在 AIME 協議中，Access Code 轉 UID 是解密過程，UID 轉 Access Code 是加密
        $decrypted = openssl_decrypt(
            $data,
            'AES-128-ECB',
            $key,
            OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING
        );

        if (!$decrypted) {
            return null;
        }

        // 4. 取前 8 bytes 並轉為 16 進位字串即為物理 UID/IDm
        return strtolower(bin2hex(substr($decrypted, 0, 8)));
    }

    /**
     * 將 16 碼 UID (Hex) 轉換為官方 20 位 Access Code
     * * @param string $uid 16位十六進位 UID
     * @return string|null 20位數字 Access Code
     */
    public static function uidToAccessCode(string $uid): ?string
    {
        if (strlen($uid) !== 16) {
            return null;
        }

        // 1. 將 Hex UID 轉為 binary 並補足到 16 bytes (AES 區塊大小)
        $binaryUid = hex2bin($uid);
        $paddedData = str_pad($binaryUid, 16, "\0");

        // 2. 準備密鑰
        $key = substr(self::AES_KEY, 0, 16);

        // 3. 使用 AES-128-ECB 進行加密
        $encrypted = openssl_encrypt(
            $paddedData,
            'AES-128-ECB',
            $key,
            OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING
        );

        if (!$encrypted) {
            return null;
        }

        // 4. 將前 10 bytes 每一個 byte 轉為兩位十進位數字，組成 20 位
        $accessCode = "";
        $bytes = substr($encrypted, 0, 10);
        for ($i = 0; $i < 10; $i++) {
            $accessCode .= str_pad((string)ord($bytes[$i]), 2, '0', STR_PAD_LEFT);
        }

        return $accessCode;
    }
}
