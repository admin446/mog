@extends('layouts.app')

@section('title', '新增看板排程')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="mb-1">
                <ol class="breadcrumb" aria-label="breadcrumbs">
                    <li class="breadcrumb-item"><a href="{{ route('admin.signage.schedules.index') }}">排程管理</a></li>
                    <li class="breadcrumb-item active" aria-current="page">新增排程</li>
                </ol>
            </div>
            <h2 class="page-title">新增看板排程</h2>
        </div>
        <div class="col-auto ms-auto d-print-none">
            <a href="{{ route('admin.signage.schedules.index') }}" class="btn btn-secondary">
                <i class="ti ti-arrow-back-up me-2"></i>返回列表
            </a>
        </div>
    </div>
@endsection

@section('content')
    {{-- 初始化 Alpine.js 資料模型 --}}
    <div class="card" x-data="scheduleForm()">
        <div class="card-header">
            <h3 class="card-title">排程設定</h3>
        </div>
        <form action="{{ route('admin.signage.schedules.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row">
                    {{-- 左側：基本資訊與目標設定 --}}
                    <div class="col-md-6">
                        <fieldset class="form-fieldset">
                            <legend>1. 基本資訊</legend>

                            <div class="mb-3">
                                <label class="form-label required">排程名稱</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="例如：春季新品促銷" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">播放版型 (Layout)</label>
                                <select name="layout_id" class="form-select @error('layout_id') is-invalid @enderror" required>
                                    <option value="">-- 請選擇版型 --</option>
                                    @foreach($layouts as $layout)
                                        <option value="{{ $layout->id }}" @selected(old('layout_id') == $layout->id)>{{ $layout->name }}</option>
                                    @endforeach
                                </select>
                                @error('layout_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">排程狀態</label>
                                <label class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                    <span class="form-check-label">啟用此排程</span>
                                </label>
                            </div>
                        </fieldset>

                        <fieldset class="form-fieldset">
                            <legend>2. 目標設備設定</legend>

                            <div class="mb-3">
                                <label class="form-label required">目標類型</label>
                                <div class="form-selectgroup">
                                    <label class="form-selectgroup-item">
                                        {{-- 透過 x-model 雙向綁定目標類型 --}}
                                        <input type="radio" name="schedulable_type" value="App\Models\DeviceGroup" class="form-selectgroup-input" x-model="targetType">
                                        <span class="form-selectgroup-label"><i class="ti ti-devices me-1"></i> 設備群組</span>
                                    </label>
                                    <label class="form-selectgroup-item">
                                        <input type="radio" name="schedulable_type" value="App\Models\Device" class="form-selectgroup-input" x-model="targetType">
                                        <span class="form-selectgroup-label"><i class="ti ti-device-tv me-1"></i> 單一設備</span>
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">選擇目標</label>

                                {{-- 群組下拉選單 (只有當 targetType 為群組時才啟用且顯示) --}}
                                <select name="schedulable_id" class="form-select" x-show="targetType === 'App\\Models\\DeviceGroup'" x-bind:disabled="targetType !== 'App\\Models\\DeviceGroup'" required x-cloak>
                                    <option value="">-- 請選擇群組 --</option>
                                    @foreach($deviceGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>

                                {{-- 單一設備下拉選單 (只有當 targetType 為設備時才啟用且顯示) --}}
                                <select name="schedulable_id" class="form-select" x-show="targetType === 'App\\Models\\Device'" x-bind:disabled="targetType !== 'App\\Models\\Device'" required x-cloak>
                                    <option value="">-- 請選擇設備 --</option>
                                    @foreach($devices as $device)
                                        <option value="{{ $device->id }}">{{ $device->name }} ({{ $device->mac_address }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </fieldset>
                    </div>

                    {{-- 右側：時間與優先級設定 --}}
                    <div class="col-md-6">
                        <fieldset class="form-fieldset">
                            <legend>3. 排程與優先級規則</legend>

                            <div class="mb-3">
                                <label class="form-label required">優先級別</label>
                                {{-- 透過 x-model 雙向綁定優先級，驅動下方的欄位顯示 --}}
                                <select name="priority" class="form-select @error('priority') is-invalid @enderror" x-model="priority" required>
                                    <option value="50">Level 50 - 預設播放 (無排程時的墊檔畫面)</option>
                                    <option value="40">Level 40 - 週期排程 (指定每週的特定日子與時段)</option>
                                    <option value="30">Level 30 - 預約插播 (指定未來的特定日期區間與時段)</option>
                                    <option value="20">Level 20 - 當日插播 (僅限今日的特定時段)</option>
                                    <option value="10">Level 10 - 緊急插播 (無視時間限制，強制霸屏)</option>
                                </select>
                                <div class="form-hint text-primary mt-2">
                                    <i class="ti ti-info-circle"></i> 數字越小，優先權越高。若同一時間有多個排程衝突，系統會播放優先級最高的版型。
                                </div>
                            </div>

                            {{-- 日期區間 (僅預約 30、週期 40 顯示) --}}
                            <div class="row mb-3" x-show="showDateRange" x-collapse x-cloak>
                                <div class="col-6">
                                    <label class="form-label">開始日期</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" x-bind:required="showDateRange">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">結束日期</label>
                                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                                    <div class="form-hint">留空代表無限期</div>
                                </div>
                            </div>

                            {{-- 星期幾勾選 (僅週期 40 顯示) --}}
                            <div class="mb-3" x-show="showWeekdays" x-collapse x-cloak>
                                <label class="form-label required">適用星期</label>
                                <div class="d-flex flex-wrap gap-3">
                                    @php $days = [1=>'週一', 2=>'週二', 3=>'週三', 4=>'週四', 5=>'週五', 6=>'週六', 7=>'週日']; @endphp
                                    @foreach($days as $val => $label)
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="weekdays[]" value="{{ $val }}" checked>
                                            <span class="form-check-label">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- 時段區間 (當日 20、預約 30、週期 40 顯示) --}}
                            <div class="row mb-3" x-show="showTimeRange" x-collapse x-cloak>
                                <div class="col-6">
                                    <label class="form-label">開始時間</label>
                                    <input type="time" name="start_time" class="form-control" value="{{ old('start_time') }}">
                                    <div class="form-hint">留空代表 00:00</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">結束時間</label>
                                    <input type="time" name="end_time" class="form-control" value="{{ old('end_time') }}">
                                    <div class="form-hint">留空代表 23:59</div>
                                </div>
                            </div>

                        </fieldset>
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-2"></i> 儲存排程
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        // Alpine.js 元件邏輯
        document.addEventListener('alpine:init', () => {
            Alpine.data('scheduleForm', () => ({
                // 預設資料模型
                targetType: 'App\\Models\\DeviceGroup',
                priority: '50', // 預設為預設播放

                // 動態判斷是否顯示日期區間 (Level 30, 40)
                get showDateRange() {
                    return ['30', '40'].includes(this.priority);
                },
                // 動態判斷是否顯示時段區間 (Level 20, 30, 40)
                get showTimeRange() {
                    return ['20', '30', '40'].includes(this.priority);
                },
                // 動態判斷是否顯示星期幾勾選框 (僅 Level 40)
                get showWeekdays() {
                    return this.priority === '40';
                }
            }))
        })
    </script>
    <style>
        /* 避免 Alpine 尚未載入時閃爍 */
        [x-cloak] { display: none !important; }
    </style>
@endsection
