@extends('layouts.app')

@section('title', '會員等級管理 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">會員等級管理 (Levels)</h2>
        <div class="text-secondary mt-1">動態設定系統的會員等級門檻與視覺標籤。</div>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.levels.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-2"></i> 新增等級
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    @if ($errors->any())
        <div class="card-body border-bottom">
            <div class="alert alert-danger mb-0">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
                    <th>等級名稱</th>
                    <th>視覺標籤預覽</th>
                    <th>達成門檻 (點數)</th>
                    <th>該等級會員數</th>
                    <th class="w-1">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($levels as $level)
                <tr>
                    <td class="font-weight-medium">{{ $level->name }}</td>
                    <td>
                        <span class="badge {{ $level->color_code }}">{{ $level->name }}</span>
                    </td>
                    <td>
                        <div class="text-secondary">{{ number_format($level->requirement_points) }} 點</div>
                    </td>
                    <td>
                        {{ $level->users_count }} 人
                    </td>
                    <td>
                        <div class="btn-list flex-nowrap">
                            <a href="{{ route('admin.levels.edit', $level) }}" class="btn btn-white btn-sm">
                                <i class="ti ti-pencil me-1"></i> 編輯
                            </a>
                            <form action="{{ route('admin.levels.destroy', $level) }}" method="POST" class="delete-form d-inline">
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
                    <td colspan="5" class="text-center text-muted py-5">
                        <i class="ti ti-medal text-secondary mb-3" style="font-size: 3rem;"></i><br>
                        <h4>目前尚未設定任何會員等級。</h4>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script type="module">
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: '確定要刪除此等級嗎？',
                text: "如果有會員還處於這個等級，系統將會拒絕刪除！",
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
