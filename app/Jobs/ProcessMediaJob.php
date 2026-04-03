<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

// 引入 Intervention Image V3 (圖片處理)
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

// 引入 Laravel FFMpeg (影音處理)
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use FFMpeg\Format\Video\X264;
use FFMpeg\Format\Audio\Mp3;

class ProcessMediaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // 影音轉檔非常耗時，建議將超時時間拉長至 1 小時
    public $timeout = 3600;

    public function __construct(
        public string $filePath,
        public string $action,
        public string $quality
    ) {}

    public function handle(): void
    {
        $disk = Storage::disk('public');
        // 組合出相對於 public 磁碟的路徑
        $relativePath = 'signage/media/' . $this->filePath;

        if (!$disk->exists($relativePath)) return;

        try {
            switch ($this->action) {
                case 'compress_image':
                    // 圖片處理依然需要絕對物理路徑
                    $this->processImage($disk->path($relativePath));
                    break;
                case 'transcode_video':
                    // FFMpeg 套件直接吃 Laravel Disk 的相對路徑
                    $this->processVideo($relativePath);
                    break;
                case 'transcode_audio':
                    $this->processAudio($relativePath);
                    break;
            }

            // 處理完成後，清除目錄快取，讓前端畫面更新
            \App\Actions\Signage\ScanMultimediaAction::clearCache();

        } catch (\Exception $e) {
            Log::error("媒體處理失敗 [{$this->filePath}]: " . $e->getMessage());
        }
    }

    private function processImage(string $absolutePath): void
    {
        $manager = new ImageManager(new Driver());
        $img = $manager->read($absolutePath);

        if ($this->quality === '1080p') {
            $img->scaleDown(width: 1920, height: 1080);
        } elseif ($this->quality === '720p') {
            $img->scaleDown(width: 1280, height: 720);
        }

        $img->save($absolutePath, quality: 80);
    }

    private function processVideo(string $relativePath): void
    {
        $tempPath = $relativePath . '.temp.mp4';
        $width = $this->quality === '1080p' ? 1920 : 1280;
        $height = $this->quality === '1080p' ? 1080 : 720;

        // FFMpeg 優雅的 Fluent API
        FFMpeg::fromDisk('public')
            ->open($relativePath)
            ->export()
            ->toDisk('public')
            ->inFormat(new X264('libmp3lame', 'libx264'))
            ->resize($width, $height) // 內建直覺的縮放方法
            ->save($tempPath);

        // 轉檔完成後取代原檔
        Storage::disk('public')->move($tempPath, $relativePath);
    }

    private function processAudio(string $relativePath): void
    {
        // 確保音檔統一轉為 .mp3 結尾
        $pathInfo = pathinfo($relativePath);
        $newRelativePath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.mp3';
        $tempPath = $relativePath . '.temp.mp3';

        $kiloBitrate = $this->quality === '256k' ? 256 : 128;

        $format = new Mp3();
        $format->setAudioKiloBitrate($kiloBitrate);

        FFMpeg::fromDisk('public')
            ->open($relativePath)
            ->export()
            ->toDisk('public')
            ->inFormat($format)
            ->save($tempPath);

        // 如果原本是 wav，刪除原檔；然後將暫存檔更名為正式檔
        if ($relativePath !== $newRelativePath) {
            Storage::disk('public')->delete($relativePath);
        }
        Storage::disk('public')->move($tempPath, $newRelativePath);
    }
}
