@extends('layouts.app')

@section('title', '點數序號管理 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">點數卡 / 序號管理</h2>
        <div class="text-secondary mt-1">批次產生與管理可用於前台兌換的點數序號。</div>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.serial-codes.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-2"></i> 批次產生序號
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header border-bottom-0">
        <div class="btn-list">
            <a href="{{ route('admin.serial-codes.index', ['status' => 'all']) }}" class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">全部</a>
            <a href="{{ route('admin.serial-codes.index', ['status' => 'unused']) }}" class="btn btn-sm {{ $status === 'unused' ? 'btn-success' : 'btn-outline-success' }}">待使用</a>
            <a href="{{ route('admin.serial-codes.index', ['status' => 'used']) }}" class="btn btn-sm {{ $status === 'used' ? 'btn-secondary' : 'btn-outline-secondary' }}">已兌換</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
                    <th>兌換序號</th>
                    <th>面額 (點數)</th>
                    <th>狀態 / 兌換人</th>
                    <th>使用期限</th>
                    <th class="w-1">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($serialCodes as $code)
                <tr>
                    <td>
                        <span class="font-monospace fw-bold user-select-all">{{ $code->code }}</span>
                    </td>
                    <td>
                        <span class="text-primary fw-bold">{{ number_format($code->points) }} 點</span>
                    </td>
                    <td>
                        @if($code->is_used)
                            <span class="badge bg-secondary text-secondary-fg mb-1">已兌換</span>
                            <div class="text-muted text-sm">
                                由 {{ $code->user->name ?? '未知' }} 於<br>
                                {{ $code->used_at->format('Y-m-d H:i') }} 兌換
                            </div>
                        @else
                            <span class="badge bg-green text-green-fg">待使用</span>
                        @endif
                    </td>
                    <td class="text-secondary">
                        @if($code->expires_at)
                            @if($code->expires_at->isPast() && !$code->is_used)
                                <span class="text-danger fw-bold">已過期</span><br>
                            @endif
                            {{ $code->expires_at->format('Y-m-d') }}
                        @else
                            無期限
                        @endif
                    </td>
                    <td>
                        @if(!$code->is_used)
                        <form action="{{ route('admin.serial-codes.destroy', $code) }}" method="POST" class="delete-form d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-delete btn-icon" title="刪除未使用序號">
                                <i class="ti ti-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        <i class="ti ti-ticket-off mb-3 text-secondary" style="font-size: 3rem;"></i><br>
                        <h4>目前沒有符合條件的序號</h4>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($serialCodes->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-center">
        {{ $serialCodes->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<script type="module">
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: '確定要刪除此序號嗎？',
                text: "刪除後，拿到這組序號的會員將無法進行兌換！",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6e7582',
                confirmButtonText: '確定刪除',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
@endsection
