<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\CreateLevelAction;
use App\Actions\Admin\DeleteLevelAction;
use App\Actions\Admin\UpdateLevelAction;
use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LevelController extends Controller
{
    /**
     * Tabler 支援的徽章顏色清單
     */
    private array $tablerColors = [
        'bg-blue' => '藍色', 'bg-azure' => '天藍', 'bg-indigo' => '靛藍',
        'bg-purple' => '紫色', 'bg-pink' => '粉紅', 'bg-red' => '紅色',
        'bg-orange' => '橘色', 'bg-yellow' => '黃色', 'bg-lime' => '萊姆綠',
        'bg-green' => '綠色', 'bg-teal' => '藍綠', 'bg-cyan' => '青色', 'bg-dark' => '黑色'
    ];

    public function index(): View
    {
        // 這裡可以直接使用我們做好的快取方法
        //$levels = Level::getCachedLevels();
        // 後台需要即時數據！使用 withCount('users') 可以一次性把關聯人數算好，效能極佳
        $levels = \App\Models\Level::withCount('users')
                    ->orderBy('requirement_points', 'asc')
                    ->get();
        $colors = $this->tablerColors;

        return view('admin.levels.index', compact('levels', 'colors'));
    }

    /**
     * 顯示新增等級表單
     */
    public function create(): \Illuminate\View\View
    {
        $colors = $this->tablerColors;
        return view('admin.levels.create', compact('colors'));
    }

    public function store(Request $request, CreateLevelAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:levels,name'],
            'requirement_points' => ['required', 'integer', 'min:0'],
            'color_code' => ['required', 'string', 'in:' . implode(',', array_keys($this->tablerColors))],
        ]);

        $action->execute($validated);

        return back()->with('toast_success', '會員等級新增成功！');
    }

    /**
     * 顯示編輯等級表單
     */
    public function edit(\App\Models\Level $level): \Illuminate\View\View
    {
        $colors = $this->tablerColors;
        return view('admin.levels.edit', compact('level', 'colors'));
    }

    public function update(Request $request, Level $level, UpdateLevelAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:levels,name,' . $level->id],
            'requirement_points' => ['required', 'integer', 'min:0'],
            'color_code' => ['required', 'string', 'in:' . implode(',', array_keys($this->tablerColors))],
        ]);

        $action->execute($level, $validated);

        return back()->with('toast_success', '會員等級設定已更新！');
    }

    public function destroy(Level $level, DeleteLevelAction $action): RedirectResponse
    {
        try {
            $action->execute($level);
            return back()->with('swal_success', '會員等級已成功刪除。');
        } catch (\Exception $e) {
            return back()->with('swal_error', $e->getMessage());
        }
    }
}
