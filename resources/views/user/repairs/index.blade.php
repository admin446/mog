@extends('layouts.app')

@section('title', '我的報修紀錄 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">我的報修紀錄</h2>
        <div class="text-secondary mt-1">追蹤您所提交的設備報修進度與總部回覆。</div>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('user.repairs.create') }}" class="btn btn-primary d-none d-sm-inline-block">
            <i class="ti ti-plus me-2"></i> 填寫新報修單
        </a>
        <a href="{{ route('user.repairs.create') }}" class="btn btn-primary d-sm-none btn-icon" aria-label="填寫新報修單">
            <i class="ti ti-plus"></i>
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter table-mobile-md card-table">
                    <thead>
                        <tr>
                            <th>報修單號 / 日期</th>
                            <th>發生分店</th>
                            <th>故障設備</th>
                            <th>處理進度 & 總部回覆</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($repairs as $repair)
                        <tr>
                            <td data-label="報修單號 / 日期">
                                <div class="font-weight-medium">#REP-{{ str_pad($repair->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div class="text-secondary text-sm">{{ $repair->created_at->format('Y-m-d H:i') }}</div>
                            </td>
                            <td data-label="發生分店">
                                <div><i class="ti ti-building-store text-secondary me-1"></i> {{ $repair->store->name }}</div>
                            </td>
                            <td data-label="故障設備">
                                <div class="text-truncate" style="max-width: 200px;" title="{{ $repair->device_name }}">
                                    {{ $repair->device_name }}
                                </div>
                            </td>
                            <td data-label="處理進度 & 總部回覆">
                                @php $badge = $repair->status_badge; @endphp
                                <div class="mb-1">
                                    <span class="badge {{ $badge['color'] }} text-white">{{ $badge['label'] }}</span>
                                </div>
                                @if($repair->admin_note)
                                    <div class="text-secondary text-sm bg-body-tertiary p-2 rounded mt-2 border">
                                        <i class="ti ti-message-circle-2 me-1"></i> <strong>總部回覆：</strong><br>
                                        {!! nl2br(e($repair->admin_note)) !!}
                                    </div>
                                @else
                                    <div class="text-muted text-sm mt-1">尚未有回覆備註</div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="ti ti-tool mb-3 text-secondary" style="font-size: 3rem;"></i><br>
                                <h4>您目前沒有任何報修紀錄</h4>
                                <p class="text-secondary">如果在使用設備時遇到問題，可以隨時點擊上方按鈕回報給我們。</p>
                                <a href="{{ route('user.repairs.create') }}" class="btn btn-outline-primary mt-2">立即報修</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($repairs->hasPages())
            <div class="card-footer d-flex align-items-center justify-content-center">
                {{ $repairs->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
