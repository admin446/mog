<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * 顯示首頁儀表板與店家列表
     */
    public function index()
    {
        // 抓取所有已啟用的店家，並按建立時間排序
        $stores = Store::where('is_active', true)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('welcome', compact('stores'));
    }
}
