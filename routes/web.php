<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\CardController;
use App\Http\Controllers\User\RepairController;
use App\Http\Controllers\User\TwoFactorController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\PointController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\PointSerialCodeController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\RepairRequestController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\Signage\LayoutController;
use App\Http\Controllers\Admin\Signage\DeviceGroupController;
use App\Http\Controllers\Admin\Signage\DeviceController;
use App\Http\Controllers\Admin\Signage\MediaLibraryController;
use App\Http\Controllers\Admin\Signage\SignageScheduleController;

use Illuminate\Support\Facades\Route;


// 訪客專用路由 (未登入狀態)
Route::middleware('guest')->group(function () {
    // 註冊
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // 登入
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// 會員專用路由 (已登入狀態)
Route::middleware('auth')->group(function () {
    // 系統首頁/儀表板
    Route::get('/', [HomeController::class, 'index'])->name('dashboard');

    // 2FA 啟用與停用
    Route::post('/profile/2fa/enable', [TwoFactorController::class, 'enable'])->name('profile.2fa.enable');
    Route::post('/profile/2fa/disable', [TwoFactorController::class, 'disable'])->name('profile.2fa.disable');
    // 個人資料
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // 報修紀錄
    Route::prefix('my-repairs')->name('user.repairs.')->group(function () {
        Route::get('/', [RepairController::class, 'index'])->name('index');
        Route::get('/create', [RepairController::class, 'create'])->name('create');
        Route::post('/', [RepairController::class, 'store'])->name('store');
    });

    // 前台會員：點數錢包與序號兌換
    Route::prefix('my-points')->name('user.points.')->group(function () {
        Route::get('/redeem', [PointController::class, 'showRedeemForm'])->name('redeem');
        Route::post('/redeem', [PointController::class, 'redeem'])->name('redeem.post');
    });

    // ==========================================
    // 卡片綁定與管理
    // ==========================================
    Route::prefix('my-cards')->name('user.cards.')->group(function () {
        // 1. 狀態看板（列表頁）
        Route::get('/', [CardController::class, 'index'])->name('index');

        // 2. 手動綁卡（20 碼 Access Code）
        Route::get('/manual', [CardController::class, 'createManual'])->name('create_manual');
        Route::post('/manual', [CardController::class, 'storeManual'])->name('store_manual');

        // 3. 進階綁卡（讀卡機感應 UID）
        Route::get('/advanced', [CardController::class, 'createAdvanced'])->name('create_advanced');
        Route::post('/advanced', [CardController::class, 'storeAdvanced'])->name('store_advanced');

        // 4. 解除綁定
        Route::delete('/{userCard}', [CardController::class, 'destroy'])->name('destroy');
    });

    // 後台管理路由 (需具備「檢視會員」權限，Super Admin 則由 Gate 攔截全通) ===
    Route::prefix('admin')->name('admin.')->middleware(['can:檢視會員'])->group(function () {

        // 會員管理
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::put('/users/{user}/roles', [UserController::class, 'updateRoles'])->name('users.roles.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // 等級管理
        Route::middleware(['can:檢視會員'])->group(function () {
            Route::get('/levels', [LevelController::class, 'index'])->name('levels.index');
            Route::get('/levels/create', [LevelController::class, 'create'])->name('levels.create'); // 新增
            Route::post('/levels', [LevelController::class, 'store'])->name('levels.store');
            Route::get('/levels/{level}/edit', [LevelController::class, 'edit'])->name('levels.edit'); // 新增
            Route::put('/levels/{level}', [LevelController::class, 'update'])->name('levels.update');
            Route::delete('/levels/{level}', [LevelController::class, 'destroy'])->name('levels.destroy');
        });

        // 點數與序號管理
        Route::middleware(['can:管理點數'])->group(function () {
            // 點數序號管理
            Route::get('/serial-codes', [PointSerialCodeController::class, 'index'])->name('serial-codes.index');
            Route::get('/serial-codes/create', [PointSerialCodeController::class, 'create'])->name('serial-codes.create');
            Route::post('/serial-codes', [PointSerialCodeController::class, 'store'])->name('serial-codes.store');
            Route::delete('/serial-codes/{serialCode}', [PointSerialCodeController::class, 'destroy'])->name('serial-codes.destroy');
        });

        // 店家與報修管理
        Route::middleware(['can:管理店家'])->group(function () {
            // 店家 CRUD
            Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
            Route::get('/stores/create', [StoreController::class, 'create'])->name('stores.create');
            Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');
            Route::get('/stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.edit');
            Route::put('/stores/{store}', [StoreController::class, 'update'])->name('stores.update');
            Route::delete('/stores/{store}', [StoreController::class, 'destroy'])->name('stores.destroy');
            // 報修單管理
            Route::get('/repairs', [RepairRequestController::class, 'index'])->name('repairs.index');
            Route::post('/repairs', [RepairRequestController::class, 'store'])->name('repairs.store');
            Route::get('/repairs/{repairRequest}', [RepairRequestController::class, 'show'])->name('repairs.show');
            Route::put('/repairs/{repairRequest}/status', [RepairRequestController::class, 'updateStatus'])->name('repairs.update-status');
        });

        // ==========================================
        // 數位看板與設備管理
        // ==========================================
        Route::middleware(['can:管理看板'])->prefix('signage')->name('signage.')->group(function () {
            // 設備群組管理 (Device Groups)
            Route::get('/groups', [DeviceGroupController::class, 'index'])->name('groups.index');
            Route::get('/groups/create', [DeviceGroupController::class, 'create'])->name('groups.create');
            Route::post('/groups', [DeviceGroupController::class, 'store'])->name('groups.store');
            Route::get('/groups/{group}/edit', [DeviceGroupController::class, 'edit'])->name('groups.edit');
            Route::put('/groups/{group}', [DeviceGroupController::class, 'update'])->name('groups.update');
            Route::delete('/groups/{group}', [DeviceGroupController::class, 'destroy'])->name('groups.destroy');
            // 設備單機管理 (Devices)
            Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
            Route::get('/devices/create', [DeviceController::class, 'create'])->name('devices.create'); // 新增/配對設備
            Route::post('/devices', [DeviceController::class, 'store'])->name('devices.store');
            Route::get('/devices/{device}/edit', [DeviceController::class, 'edit'])->name('devices.edit');
            Route::put('/devices/{device}', [DeviceController::class, 'update'])->name('devices.update');
            Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy');
            // 畫布版型管理 (Layouts)
            Route::get('/layouts', [LayoutController::class, 'index'])->name('layouts.index');
            Route::get('/layouts/create', [LayoutController::class, 'create'])->name('layouts.create');
            Route::post('/layouts', [LayoutController::class, 'store'])->name('layouts.store');
            Route::get('/layouts/{layout}/edit', [LayoutController::class, 'edit'])->name('layouts.edit');
            Route::put('/layouts/{layout}', [LayoutController::class, 'update'])->name('layouts.update');
            Route::delete('/layouts/{layout}', [LayoutController::class, 'destroy'])->name('layouts.destroy');
            // 媒體庫管理 (Media Library)
            Route::get('/media', [MediaLibraryController::class, 'index'])->name('media.index');
            Route::get('/media/list/{folder}', [MediaLibraryController::class, 'list'])->name('media.list');
            Route::get('/media/upload/{folder}', [MediaLibraryController::class, 'uploadPage'])->name('media.upload.page');
            Route::post('/media/folder', [MediaLibraryController::class, 'createFolder'])->name('media.folder.create');
            Route::post('/media/upload', [MediaLibraryController::class, 'upload'])->name('media.upload');
            Route::post('/media/rename', [MediaLibraryController::class, 'rename'])->name('media.rename');
            Route::post('/media/process', [MediaLibraryController::class, 'processMedia'])->name('media.process');
            Route::delete('/media/destroy', [MediaLibraryController::class, 'destroy'])->name('media.destroy');
            // 排程管理
            Route::get('/schedules', [SignageScheduleController::class, 'index'])->name('schedules.index');
            Route::get('/schedules/create', [SignageScheduleController::class, 'create'])->name('schedules.create');
            Route::post('/schedules', [SignageScheduleController::class, 'store'])->name('schedules.store');

        });

        // 權限管理
        Route::middleware(['can:管理權限'])->group(function () {
            Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
            Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
            Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
            Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
            Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
            Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
        });
    });

    // 登出
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
