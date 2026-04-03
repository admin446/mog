@extends('layouts.app')

@section('title', '線上報修單管理 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">線上報修單管理</h2>
        <div class="text-secondary mt-1">追蹤各店家的設備損壞回報與維修進度。</div>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
                    <th>報修單號 / 日期</th>
                    <th>所屬店家</th>
                    <th>通報人</th>
                    <th>故障設備</th>
                    <th>處理狀態</th>
                    <th class="w-1">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $repair)
                <tr>
                    <td>
                        <div class="font-weight-medium">#REP-{{ str_pad($repair->id, 5, '0', STR_PAD_LEFT) }}</div>
                        <div class="text-secondary text-sm">{{ $repair->created_at->format('Y-m-d H:i') }}</div>
                    </td>
                    <td>
                        <div><i class="ti ti-building-store text-secondary me-1"></i> {{ $repair->store->name }}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-xs me-2 rounded-circle" style="background-image: url('{{ $repair->user->avatar_path ? asset('storage/'.$repair->user->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($repair->user->name).'&background=random' }}')"></span>
                            {{ $repair->user->name }}
                        </div>
                    </td>
                    <td>
                        <div class="text-truncate" style="max-width: 200px;" title="{{ $repair->device_name }}">
                            {{ $repair->device_name }}
                        </div>
                    </td>
                    <td>
                        @php $badge = $repair->status_badge; @endphp
                        <span class="badge {{ $badge['color'] }} text-white">{{ $badge['label'] }}</span>
                    </td>
                    <td>
                        <a href="{{ route('admin.repairs.show', $repair) }}" class="btn btn-white btn-sm">
                            <i class="ti ti-eye me-1"></i> 檢視 / 處理
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="ti ti-clipboard-check mb-2" style="font-size: 2rem;"></i><br>
                        目前沒有任何報修紀錄，設備狀況良好！
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($requests->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-center">
        {{ $requests->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
