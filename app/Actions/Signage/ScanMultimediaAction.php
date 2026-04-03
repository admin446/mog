<?php

declare(strict_types=1);

namespace App\Actions\Signage;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ScanMultimediaAction
{
    private string $basePath = 'signage/media';

    // 定義一個常數作為快取鍵值
    public const CACHE_KEY = 'media_directories';

    /**
     * 掃描所有目錄及其統計數據
     */
    public function getDirectories(): array
    {
        return Cache::remember(self::CACHE_KEY, 600, function () {
            $disk = Storage::disk('public');
            $dirs = $disk->directories($this->basePath);

            $data = [];
            foreach ($dirs as $dir) {
                $files = $disk->files($dir);
                $totalSize = array_sum(array_map(fn($f) => $disk->size($f), $files));

                $data[] = [
                    'name' => basename($dir),
                    'file_count' => count($files),
                    'total_size' => round($totalSize / 1048576, 2) . ' MB',
                    'last_modified' => \Carbon\Carbon::createFromTimestamp($disk->lastModified($dir))
                                        ->setTimezone('Asia/Taipei')->format('Y-m-d H:i')
                ];
            }
            return $data;
        });
    }

    /**
     * 掃描特定目錄下的檔案 (自然排序)
     */
    public function getFiles(string $folder): array
    {
        $targetPath = $this->basePath . '/' . $folder;
        $disk = Storage::disk('public');

        if (!$disk->exists($targetPath)) return [];

        // 利用資料夾的最後修改時間作為動態快取 Key，解決手動清除快取的麻煩
        $folderMTime = $disk->lastModified($targetPath);
        $cacheKey = "media_files_" . md5($folder) . "_{$folderMTime}";

        return Cache::remember($cacheKey, 600, function () use ($disk, $targetPath) {
            $allFiles = $disk->files($targetPath);

            // 💡 修正：使用 strnatcasecmp 達成 100% 吻合 Windows 的不分大小寫自然排序
            usort($allFiles, fn($a, $b) => strnatcasecmp(basename($a), basename($b)));

            return array_map(function ($file) use ($disk) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $absolutePath = $disk->path($file);
                $relativeUrl = parse_url($disk->url($file), PHP_URL_PATH);

                $resolution = '-';
                $duration = '-';
                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);

                // 讀取圖片解析度
                if ($isImage) {
                    $info = @getimagesize($absolutePath);
                    if ($info) $resolution = "{$info[0]} x {$info[1]}";
                }
                // 讀取影片/音頻解析度與時長
                elseif (in_array($ext, ['mp4', 'mp3', 'wav'])) {
                    try {
                        $media = FFMpeg::fromDisk('public')->open($file);
                        $duration = gmdate("H:i:s", (int)$media->getDurationInSeconds());

                        if ($ext === 'mp4') {
                            $videoStream = $media->getVideoStream();
                            if ($videoStream) {
                                $resolution = $videoStream->getDimensions()->getWidth() . ' x ' . $videoStream->getDimensions()->getHeight();
                            }
                        }
                    } catch (\Exception $e) {
                        // 略過讀取失敗的檔案
                    }
                }

                return [
                    'name' => basename($file),
                    'url'  => $relativeUrl,
                    'size' => $this->formatBytes($disk->size($file)),
                    'extension' => $ext,
                    'is_image' => $isImage,
                    'resolution' => $resolution,
                    'duration' => $duration,
                    'last_modified' => \Carbon\Carbon::createFromTimestamp($disk->lastModified($file))
                                        ->setTimezone('Asia/Taipei')->format('Y-m-d H:i:s')
                ];
            }, $allFiles);
        });
    }

    /**
     * 清除目錄統計快取
     * 當新增、刪除、上傳、重新命名時，請呼叫此方法
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * 動態格式化檔案大小 (支援 B 到 TB)
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        return round($bytes / (1024 ** $pow), $precision) . ' ' . $units[$pow];
    }
}
