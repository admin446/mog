@extends('layouts.app')

@section('title', '排程管理')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <h2 class="page-title">看板排程管理</h2>
            <div class="text-secondary mt-1">管理各設備與群組的播放優先級與時段</div>
        </div>
        <div class="col-auto ms-auto d-print-none">
            <div class="btn-list">
                <a href="{{ route('admin.signage.schedules.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-2"></i> 新增排程
                </a>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-hover">
                <thead>
                    <tr>
                        <th class="w-1">狀態</th>
                        <th>優先級別</th>
                        <th>排程名稱</th>
                        <th>目標對象</th>
                        <th>播放版型</th>
                        <th>時間條件</th>
                        <th class="w-1">操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $schedule)
                        <tr>
                            {{-- 狀態 --}}
                            <td>
                                @if($schedule->is_active)
                                    <span class="status status-green" title="啟用中"></span>
                                @else
                                    <span class="status status-red" title="已停用"></span>
                                @endif
                            </td>

                            {{-- 優先級別 --}}
                            <td>
                                @switch($schedule->priority)
                                    @case(10)
                                        <span class="badge bg-red text-red-fg" title="最高優先級：無視時間強制霸屏"><i class="ti ti-alert-triangle me-1"></i>L10 緊急</span>
                                        @break
                                    @case(20)
                                        <span class="badge bg-orange text-orange-fg"><i class="ti ti-calendar-exclamation me-1"></i>L20 當日</span>
                                        @break
                                    @case(30)
                                        <span class="badge bg-blue text-blue-fg"><i class="ti ti-calendar-time me-1"></i>L30 預約</span>
                                        @break
                                    @case(40)
                                        <span class="badge bg-green text-green-fg"><i class="ti ti-repeat me-1"></i>L40 週期</span>
                                        @break
                                    @case(50)
                                        <span class="badge bg-secondary text-secondary-fg" title="最低優先級：無其他排程時的預設畫面"><i class="ti ti-player-play me-1"></i>L50 預設</span>
                                        @break
                                @endswitch
                            </td>

                            {{-- 排程名稱 --}}
                            <td class="text-body fw-medium">{{ $schedule->name }}</td>

                            {{-- 目標對象 (多型關聯判斷) --}}
                            <td>
                                @if($schedule->schedulable_type === 'App\Models\DeviceGroup')
                                    <span class="badge bg-purple-lt">
                                        <i class="ti ti-devices me-1"></i>群組: {{ optional($schedule->schedulable)->name ?? '已刪除的群組' }}
                                    </span>
                                @else
                                    <span class="badge bg-teal-lt">
                                        <i class="ti ti-device-tv me-1"></i>設備: {{ optional($schedule->schedulable)->name ?? '已刪除的設備' }}
                                    </span>
                                @endif
                            </td>

                            {{-- 播放版型 --}}
                            <td>
                                @if($schedule->layout)
                                    <a href="#" class="text-reset">{{ $schedule->layout->name }}</a>
                                @else
                                    <span class="text-danger"><i class="ti ti-alert-circle me-1"></i>版型已遺失</span>
                                @endif
                            </td>

                            {{-- 時間條件 (依據不同優先級顯示不同細節) --}}
                            <td class="text-secondary small">
                                @if(in_array($schedule->priority, [10, 50]))
                                    <span class="text-muted"><i class="ti ti-infinity me-1"></i>無時間限制</span>
                                @else
                                    <div class="d-flex flex-column gap-1">
                                        {{-- 顯示日期區間 (L30, L40) --}}
                                        @if(in_array($schedule->priority, [30, 40]))
                                            <div>
                                                <i class="ti ti-calendar me-1"></i>
                                                {{ $schedule->start_date ? \Carbon\Carbon::parse($schedule->start_date)->format('Y/m/d') : '無限期' }}
                                                ~
                                                {{ $schedule->end_date ? \Carbon\Carbon::parse($schedule->end_date)->format('Y/m/d') : '無限期' }}
                                            </div>
                                        @endif

                                        {{-- 顯示當日插播日期 (L20) --}}
                                        @if($schedule->priority == 20)
                                            <div>
                                                <i class="ti ti-calendar-event me-1"></i> 僅限 {{ \Carbon\Carbon::parse($schedule->start_date)->format('Y/m/d') }}
                                            </div>
                                        @endif

                                        {{-- 顯示星期 (L40) --}}
                                        @if($schedule->priority == 40 && !empty($schedule->weekdays))
                                            <div>
                                                @php
                                                    $dayMap = [1=>'一', 2=>'二', 3=>'三', 4=>'四', 5=>'五', 6=>'六', 7=>'日'];
                                                    $days = array_map(fn($d) => $dayMap[$d], $schedule->weekdays);
                                                @endphp
                                                <i class="ti ti-calendar-stats me-1"></i> 星期 {{ implode(', ', $days) }}
                                            </div>
                                        @endif

                                        {{-- 顯示時段 (L20, L30, L40) --}}
                                        @if($schedule->start_time || $schedule->end_time)
                                            <div>
                                                <i class="ti ti-clock me-1"></i>
                                                {{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') : '00:00' }}
                                                ~
                                                {{ $schedule->end_time ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i') : '23:59' }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            {{-- 操作按鈕 --}}
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="{{ route('admin.signage.schedules.edit', $schedule) }}" class="btn btn-sm btn-icon btn-ghost-primary" title="編輯排程">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-icon btn-ghost-danger" title="刪除排程" onclick="confirmDeleteSchedule({{ $schedule->id }}, '{{ $schedule->name }}')">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="ti ti-calendar-cancel display-4 d-block mb-3"></i>
                                尚無任何排程紀錄，點擊右上角新增排程。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 分頁導航 --}}
        @if($schedules->hasPages())
            <div class="card-footer d-flex align-items-center">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>

    {{-- 隱藏的刪除表單 --}}
    <form id="delete-schedule-form" action="" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@section('scripts')
    <script>
        // SweetAlert2 刪除確認邏輯
        function confirmDeleteSchedule(id, name) {
            Swal.fire({
                title: '確定要刪除排程？',
                html: `即將刪除 <strong>${name}</strong><br>刪除後看板將立即重新計算播放內容！`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d63939',
                cancelButtonColor: '#6c7a91',
                confirmButtonText: '是的，確認刪除',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) {
                    // 動態組裝 Delete 路由
                    let form = document.getElementById('delete-schedule-form');
                    form.action = `/admin/signage/schedules/${id}`;
                    form.submit();
                }
            })
        }
    </script>
@endsection
