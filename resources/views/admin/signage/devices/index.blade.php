@extends('layouts.app')

@section('title', '看板設備管理 - MOG')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">看板設備管理 (Devices)</h2>
        <div class="text-secondary mt-1">配對實體電視看板、監控連線狀態並分配播放群組。</div>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.signage.devices.create') }}" class="btn btn-primary">
            <i class="ti ti-plug-connected me-2"></i>
            配對新設備
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
                    <th>設備名稱</th>
                    <th>配對短碼</th>
                    <th>所屬群組</th>
                    <th>連線狀態</th>
                    <th>最後心跳時間</th>
                    <th class="w-1">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($devices as $device)
                <tr>
                    <td>
                        <div class="d-flex py-1 align-items-center">
                            <span class="avatar me-3 rounded bg-blue-lt">
                                <i class="ti ti-device-tv"></i>
                            </span>
                            <div class="flex-fill">
                                <div class="font-weight-medium">{{ $device->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-secondary-lt user-select-all">{{ $device->pairing_code }}</span>
                    </td>
                    <td>
                        @if($device->group)
                            <a href="{{ route('admin.signage.groups.edit', $device->group) }}" class="text-reset">{{ $device->group->name }}</a>
                        @else
                            <span class="text-muted"><i class="ti ti-alert-circle text-orange"></i> 尚未指派</span>
                        @endif
                    </td>
                    <td>
                        @if($device->is_online)
                            <span class="status status-green">
                                <span class="status-dot status-dot-animated"></span> 在線
                            </span>
                        @else
                            <span class="status status-secondary">
                                <span class="status-dot"></span> 離線
                            </span>
                        @endif
                    </td>
                    <td class="text-secondary">
                        {{ $device->last_heartbeat_at ? $device->last_heartbeat_at->diffForHumans() : '從未連線' }}
                    </td>
                    <td>
                        <div class="btn-list flex-nowrap">
                            <a href="#" class="btn btn-white btn-sm">
                                <i class="ti ti-pencil me-1"></i> 編輯
                            </a>
                            <form action="{{ route('admin.signage.devices.destroy', $device) }}" method="POST" class="delete-form d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete">
                                    <i class="ti ti-trash me-1"></i> 移除
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">目前系統尚未綁定任何看板設備。</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($devices->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-center">
        {{ $devices->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<script type="module">
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: '確定要移除此設備嗎？',
                text: "移除後，該實體看板將失去連線並恢復至等待配對畫面！",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6e7582',
                confirmButtonText: '是的，我要移除',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
@endsection
