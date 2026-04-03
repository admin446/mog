<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Signage;

use App\Actions\Signage\CreateMediaDirectoryAction;
use App\Actions\Signage\DeleteMediaAction;
use App\Actions\Signage\RenameMediaAction;
use App\Actions\Signage\ScanMultimediaAction;
use App\Actions\Signage\UploadMediaFileAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;



class MediaLibraryController extends Controller
{
    protected $basePath = 'signage/media';

    public function index(ScanMultimediaAction $scanner): View
    {
        return view('admin.signage.media.index', [
            'directories' => $scanner->getDirectories()
        ]);
    }

    public function list(string $folder, ScanMultimediaAction $scanner): View
    {
        // 安全過濾路徑
        $folder = str_replace(['..', '/', '\\'], '', $folder);
        return view('admin.signage.media.list', [
            'folder' => $folder,
            'files' => $scanner->getFiles($folder)
        ]);
    }

    /**
     * 建立新資料夾
     */
    public function createFolder(Request $request, CreateMediaDirectoryAction $action): RedirectResponse
    {
        $request->validate(['folder_name' => 'required|string']);
        $action->execute('', $request->folder_name);

        return back()->with('toast_success', '目錄建立成功');
    }

    /**
     * 上傳頁面
     */
    public function uploadPage(string $folder): View
    {
        return view('admin.signage.media.upload', compact('folder'));
    }

    /**
     * 處理檔案上傳
     */
    public function upload(Request $request, UploadMediaFileAction $action): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:102400'],
            'current_path' => ['nullable', 'string']
        ]);

        try {
            $action->execute($request->input('current_path', ''), $request->file('file'));
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * 重新命名檔案或資料夾
     */
    public function rename(Request $request, RenameMediaAction $action): RedirectResponse
    {
        $request->validate([
            'old_path' => 'required|string',
            'new_name' => 'required|string',
            'type'     => 'required|in:file,directory'
        ]);

        $action->execute($request->old_path, $request->new_name, $request->type);
        return back()->with('toast_success', '重新命名成功');
    }

    /**
     * 刪除檔案或資料夾
     */
    public function destroy(Request $request, DeleteMediaAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'item_path' => ['required', 'string'],
            'type' => ['required', 'in:file,directory']
        ]);

        $action->execute($validated['item_path'], $validated['type']);
        return back()->with('toast_success', '刪除成功');
    }


    public function processMedia(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string',
            'action'    => 'required|in:compress_image,transcode_video,transcode_audio',
            'quality'   => 'required|string'
        ]);

        // 將任務推入 Laravel 佇列 (需確保 .env 中 QUEUE_CONNECTION=database 或 redis)
        \App\Jobs\ProcessMediaJob::dispatch(
            $request->file_path,
            $request->action,
            $request->quality
        );

        return back()->with('toast_success', '任務已加入背景處理佇列，完成後系統將自動取代原檔。');
    }
}
