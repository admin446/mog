<?php

declare(strict_types=1);

namespace App\Actions\Store;

use App\Models\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class CreateStoreAction
{
    public function execute(array $data, ?UploadedFile $image = null): Store
    {
        if ($image) {
            $data['image_path'] = $this->handleImageUpload($image);
        }

        return Store::create($data);
    }

    private function handleImageUpload(UploadedFile $file): string
    {
        // 讀取圖片 (支援 HEIC，將轉換為 WebP)
        $img = Image::read($file->getContent());

        // 店家圖片通常不需要裁切成正方形，我們限制最大寬度為 800px 保持比例
        $encoded = $img->scaleDown(width: 800)->toWebp(80);

        $filename = 'stores/' . uniqid('store_') . '.webp';
        Storage::disk('public')->put($filename, $encoded->toString());

        return $filename;
    }
}
