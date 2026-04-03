@extends('layouts.app')

@section('title', '畫布版型管理 - MOG')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">畫布版型管理 (Layouts)</h2>
        <div class="text-secondary mt-1">定義螢幕解析度與區塊座標 (Schema)，打造專屬的看板版面配置。</div>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.signage.layouts.create') }}" class="btn btn-primary">
            <i class="ti ti-layout-board-split me-2"></i>
            新增版型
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
                    <th>版型名稱</th>
                    <th>解析度基準</th>
                    <th>定義區塊數</th>
                    <th>套用群組數</th>
                    <th class="w-1">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layouts as $layout)
                <tr>
                    <td>
                        <div class="d-flex py-1 align-items-center">
                            <span class="avatar me-3 rounded bg-purple-lt">
                                <i class="ti ti-layout-dashboard"></i>
                            </span>
                            <div class="flex-fill">
                                <div class="font-weight-medium">{{ $layout->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-secondary-lt">{{ $layout->resolution }}</span>
                    </td>
                    <td>
                        <span class="badge bg-blue-lt">{{ is_array($layout->schema) ? count($layout->schema) : 0 }} 個區塊</span>
                    </td>
                    <td>
                        @if($layout->groups_count > 0)
                            <span class="text-green"><i class="ti ti-link me-1"></i> {{ $layout->groups_count }} 個群組使用中</span>
                        @else
                            <span class="text-muted">閒置中</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-list flex-nowrap">
                            <a href="{{ route('admin.signage.layouts.edit', $layout) }}" class="btn btn-white btn-sm">
                                <i class="ti ti-pencil me-1"></i> 編輯
                            </a>
                            <form action="{{ route('admin.signage.layouts.destroy', $layout) }}" method="POST" class="delete-form d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete" {{ $layout->groups_count > 0 ? 'disabled' : '' }}>
                                    <i class="ti ti-trash me-1"></i> 刪除
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">目前尚未定義任何畫布版型。</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($layouts->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-center">
        {{ $layouts->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<script type="module">
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            if (this.hasAttribute('disabled')) return;
            const form = this.closest('.delete-form');
            Swal.fire({
                title: '確定要刪除此版型嗎？',
                text: "刪除後將無法恢復！",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6e7582',
                confirmButtonText: '是的，我要刪除',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
@endsection
