<?php

declare(strict_types=1);

namespace App\Actions\Store;

use App\Models\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;


class UpdateStoreAction
{
    public function execute(Store $store, array $data, ?UploadedFile $image = null): Store
    {
        if ($image) {
            // 刪除舊圖片
            if ($store->image_path && Storage::disk('public')->exists($store->image_path)) {
                Storage::disk('public')->delete($store->image_path);
            }

            $img = Image::read($image->getContent());
            $encoded = $img->scaleDown(width: 800)->toWebp(80);

            $filename = 'stores/' . uniqid('store_') . '.webp';
            Storage::disk('public')->put($filename, $encoded->toString());

            $data['image_path'] = $filename;
        }

        $store->update($data);

        return $store;
    }
}
