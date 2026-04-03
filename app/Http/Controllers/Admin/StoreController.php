<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Store\CreateStoreAction;
use App\Actions\Store\DeleteStoreAction;
use App\Actions\Store\UpdateStoreAction;
use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        //$stores = Store::latest()->paginate(10);
        $stores = Store::orderBy('created_at', 'asc')->paginate(10);
        return view('admin.stores.index', compact('stores'));
    }

    public function create(): View
    {
        return view('admin.stores.create');
    }

    public function store(Request $request, CreateStoreAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'branch_code' => ['nullable', 'string', 'max:50', 'unique:stores,branch_code'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,heic', 'max:5120'],
            'is_active' => ['boolean'],
        ]);

        $action->execute($validated, $request->file('image'));

        return back()->with('toast_success', '店家資訊新增成功！');
    }

    public function edit(Store $store): View
    {
        return view('admin.stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store, UpdateStoreAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'branch_code' => ['nullable', 'string', 'max:50', 'unique:stores,branch_code,' . $store->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,heic', 'max:5120'],
            'is_active' => ['boolean'],
        ]);

        $action->execute($store, $validated, $request->file('image'));

        return back()->with('toast_success', '店家資訊已更新！');
    }

    public function destroy(Store $store, DeleteStoreAction $action): RedirectResponse
    {
        try {
            $action->execute($store);
            return back()->with('swal_success', '店家已成功刪除。');
        } catch (\Exception $e) {
            return back()->with('swal_error', $e->getMessage());
        }
    }
}
