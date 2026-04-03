@extends('layouts.app')

@section('title', '權限管理 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">群組與權限管理</h2>
        <div class="text-secondary mt-1">設定系統內的角色群組，並配置其對應的操作權限。</div>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <div class="btn-list">
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                <i class="ti ti-plus me-2"></i> 新增角色群組
            </a>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary d-sm-none btn-icon" aria-label="新增角色群組">
                <i class="ti ti-plus"></i>
            </a>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    @foreach ($roles as $role)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <h3 class="m-0">{{ $role->name }}</h3>
                    @if($role->name === 'Super Admin')
                        <span class="badge bg-red text-red-fg ms-2"><i class="ti ti-lock me-1"></i>系統鎖定</span>
                    @endif
                </div>

                <div class="mb-3">
                    <strong>擁有權限：</strong><br>
                    @if($role->name === 'Super Admin')
                        <span class="text-secondary">擁有系統所有最高權限，不受限制。</span>
                    @else
                        @forelse($role->permissions as $permission)
                            <span class="badge bg-blue-lt mb-1">{{ $permission->name }}</span>
                        @empty
                            <span class="text-muted"><i class="ti ti-shield-off me-1"></i>此角色目前沒有任何權限。</span>
                        @endforelse
                    @endif
                </div>
            </div>
            <div class="card-footer d-flex align-items-center">
                @if($role->name !== 'Super Admin')
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-white btn-sm">
                        <i class="ti ti-pencil me-1"></i> 編輯設定
                    </a>
                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="delete-form ms-auto">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm btn-delete">
                            <i class="ti ti-trash me-1"></i> 刪除
                        </button>
                    </form>
                @else
                    <div class="text-muted text-sm"><i class="ti ti-info-circle me-1"></i>系統核心角色無法編輯或刪除</div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<script type="module">
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: '確定要刪除此角色嗎？',
                text: "如果刪除，擁有此角色的所有會員將會失去對應的權限！",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6e7582',
                confirmButtonText: '是的，我要刪除',
                cancelButtonText: '取消',
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
