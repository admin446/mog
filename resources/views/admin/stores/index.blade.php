@extends('layouts.app')

@section('title', '店家資訊管理 - Music Of Station')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">店家與分店管理 (Stores)</h2>
        <div class="text-secondary mt-1">維護各分店的基本資料、聯絡方式與實體照片。</div>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.stores.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-2"></i>
            新增店家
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
                    <th>店家名稱 / 代號</th>
                    <th>聯絡資訊</th>
                    <th>營業狀態</th>
                    <th>建立時間</th>
                    <th class="w-1">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stores as $store)
                <tr>
                    <td>
                        <div class="d-flex py-1 align-items-center">
                            <span class="avatar me-3 rounded" style="background-image: url('{{ $store->image_path ? asset('storage/'.$store->image_path) : 'https://ui-avatars.com/api/?name='.urlencode($store->name).'&background=f8f9fa&color=6e7582' }}')"></span>
                            <div class="flex-fill">
                                <div class="font-weight-medium">{{ $store->name }}</div>
                                <div class="text-secondary">代號: {{ $store->branch_code ?? '無' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div><i class="ti ti-phone text-secondary me-1"></i> {{ $store->phone ?? '未提供' }}</div>
                        <div class="text-secondary text-truncate" style="max-width: 250px;" title="{{ $store->address }}">
                            <i class="ti ti-map-pin text-secondary me-1"></i> {{ $store->address ?? '未提供地址' }}
                        </div>
                    </td>
                    <td>
                        @if($store->is_active)
                            <span class="badge bg-green text-green-fg">營業中</span>
                        @else
                            <span class="badge bg-secondary text-secondary-fg">暫停營業</span>
                        @endif
                    </td>
                    <td class="text-secondary">{{ $store->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="btn-list flex-nowrap">
                            <a href="{{ route('admin.stores.edit', $store) }}" class="btn btn-white btn-sm">
                                <i class="ti ti-pencil me-1"></i> 編輯
                            </a>
                            <form action="{{ route('admin.stores.destroy', $store) }}" method="POST" class="delete-form d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete">
                                    <i class="ti ti-trash me-1"></i> 刪除
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">目前系統尚未建立任何店家資訊。</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($stores->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-center">
        {{ $stores->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<script type="module">
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: '確定要刪除此店家嗎？',
                text: "如果該店家底下還有尚未處理完成的報修單，系統將會阻擋刪除動作！",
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
