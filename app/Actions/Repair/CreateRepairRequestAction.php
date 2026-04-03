<?php

declare(strict_types=1);

namespace App\Actions\Repair;

use App\Models\RepairRequest;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class CreateRepairRequestAction
{
    public function execute(User $user, array $data, ?UploadedFile $media = null): RepairRequest
    {
        if ($media) {
            $data['image_path'] = $this->handleMediaUpload($media);
        }

        $data['user_id'] = $user->id;
        $data['status'] = 'pending';

        return RepairRequest::create($data);
    }

    /**
     * 處理多媒體上傳 (自動判斷圖片或影片)
     */
    private function handleMediaUpload(UploadedFile $file): string
    {
        $mimeType = $file->getMimeType();

        // 如果是影片格式 (例如 MP4, QuickTime MOV)
        if (str_starts_with($mimeType ?? '', 'video/')) {
            $extension = $file->getClientOriginalExtension() ?: 'mp4';
            $filename = 'repairs/' . uniqid('video_') . '.' . $extension;

            // 影片不經過 Intervention 處理，直接存入 Storage
            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));

            return $filename;
        }

        // 如果是圖片格式，交由 Intervention 處理轉為 WebP
        $img = Image::read($file->getContent());
        $encoded = $img->scaleDown(width: 1200)->toWebp(80);

        $filename = 'repairs/' . uniqid('repair_') . '.webp';
        Storage::disk('public')->put($filename, $encoded->toString());

        return $filename;
    }
}
