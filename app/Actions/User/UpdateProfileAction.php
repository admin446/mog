<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;


class UpdateProfileAction
{
    /**
     * 執行個人資料更新
     */
    public function execute(\App\Models\User $user, array $data, ?\Illuminate\Http\UploadedFile $avatar = null): void
    {
        // 基本帳號資料
        $user->name = $data['name'];
        $user->email = $data['email'];

        // 詳細個人資料 (如果前端沒填，預設為 null)
        $user->real_name = $data['real_name'] ?? null;
        $user->phone = $data['phone'] ?? null;
        $user->gender = $data['gender'] ?? null;
        $user->birthday = $data['birthday'] ?? null;
        $user->zip_code = $data['zip_code'] ?? null;
        $user->address = $data['address'] ?? null;
        $user->school = $data['school'] ?? null;

        // 社群連結 (前端會以 social_links[instagram] 這種陣列形式傳進來)
        $user->social_links = $data['social_links'] ?? null;

        if (!empty($data['password'])) {
            $user->password = \Illuminate\Support\Facades\Hash::make($data['password']);
        }

        if ($avatar) {
            $this->handleAvatarUpload($user, $avatar);
        }

        $user->save();
    }

    /**
     * 處理頭像上傳、轉換 WebP 並刪除舊圖
     */
    private function handleAvatarUpload(User $user, UploadedFile $file): void
    {
        // 刪除舊圖
        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        // 使用 Facade 與二進位內容讀取圖片
        $image = Image::read($file->getContent());

        // 裁切成 500x500 的正方形，並轉換為 WebP 格式，品質 80
        $encoded = $image->cover(500, 500)->toWebp(80);

        $filename = 'avatars/' . uniqid('avatar_') . '.webp';
        Storage::disk('public')->put($filename, $encoded->toString());

        $user->avatar_path = $filename;
    }
}
