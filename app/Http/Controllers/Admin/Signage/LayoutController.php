<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Signage;

use App\Actions\Signage\CreateLayoutAction;
use App\Actions\Signage\UpdateLayoutAction;
use App\Http\Controllers\Controller;
use App\Models\SignageLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayoutController extends Controller
{
    public function index(): View
    {
        $layouts = SignageLayout::withCount('groups')->paginate(15);
        return view('admin.signage.layouts.index', compact('layouts'));
    }

    public function create(): View
    {
        // 預設提供一個基本的全螢幕媒體區塊作為範例
        $defaultSchema = json_encode([
            [
                'id' => 'main_media',
                'type' => 'media',
                'x' => 0, 'y' => 0, 'w' => 100, 'h' => 100,
                'z_index' => 1
            ]
        ], JSON_PRETTY_PRINT);

        return view('admin.signage.layouts.create', compact('defaultSchema'));
    }

    public function store(Request $request, CreateLayoutAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'resolution' => ['required', 'string', 'regex:/^\d+x\d+$/'], // 驗證格式如 1920x1080
            'schema'     => ['required', 'json'],
        ], [
            'resolution.regex' => '解析度格式必須為 寬度x高度，例如：1080x1920',
            'schema.json'      => '畫布配置必須是有效的 JSON 格式。',
        ]);

        $action->execute($validated);

        return redirect()->route('admin.signage.layouts.index')
            ->with('success', '畫布版型已建立。');
    }

    public function edit(SignageLayout $layout): View
    {
        return view('admin.signage.layouts.edit', compact('layout'));
    }

    public function update(Request $request, SignageLayout $layout, UpdateLayoutAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'resolution' => ['required', 'string', 'regex:/^\d+x\d+$/'],
            'schema'     => ['required', 'json'],
        ]);

        $action->execute($layout, $validated);

        return redirect()->route('admin.signage.layouts.index')
            ->with('success', '畫布版型配置已更新。');
    }

    public function destroy(SignageLayout $layout): RedirectResponse
    {
        // 防呆：若有群組正在使用此版型，禁止刪除 (雖然 DB 層也設定了 restrictOnDelete)
        if ($layout->groups()->exists()) {
            return back()->with('error', '無法刪除！已有設備群組套用此版型。');
        }

        $layout->delete();

        return redirect()->route('admin.signage.layouts.index')
            ->with('success', '畫布版型已移除。');
    }
}
