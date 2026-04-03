@extends('layouts.app')

@section('title', '會員管理 - Music Of Station')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">會員列表</h2>
        <div class="text-secondary mt-1">共 {{ $users->total() }} 名會員</div>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
                    <th>會員名稱</th>
                    <th>電子郵件</th>
                    <th>後台角色</th>
                    <th>狀態</th>
                    <th>註冊時間</th>
                    <th class="w-1">操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>
                        <div class="d-flex py-1 align-items-center">
                            <span class="avatar me-3 rounded-circle" style="background-image: url('{{ $user->avatar_path ? asset('storage/'.$user->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}')"></span>
                            <div class="flex-fill">
                                <div class="font-weight-medium">{{ $user->name }}</div>
                                <div class="text-secondary"><a href="#" class="text-reset">ID: {{ $user->id }}</a></div>
                            </div>
                        </div>
                    </td>
                    <td class="text-secondary">
                        <i class="ti ti-mail me-1"></i> {{ $user->email }}
                        @if($user->two_factor_secret)
                            <span class="badge bg-green text-green-fg ms-1" title="已啟用 2FA">2FA</span>
                        @endif
                    </td>
                    <td class="text-secondary">
                        @forelse($user->roles as $role)
                            <span class="badge bg-primary text-primary-fg">{{ $role->name }}</span>
                        @empty
                            <span class="text-muted">無</span>
                        @endforelse
                    </td>
                    <td>
                        <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-success' : 'btn-outline-danger' }}">
                                @if($user->is_active)
                                    <i class="ti ti-user-check me-1"></i> 啟用中
                                @else
                                    <i class="ti ti-user-x me-1"></i> 已停權
                                @endif
                            </button>
                        </form>
                    </td>
                    <td class="text-secondary">{{ $user->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <div class="btn-list flex-nowrap">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-white btn-sm">
                                <i class="ti ti-pencil me-1"></i> 編輯
                            </a>

                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="delete-form d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete">
                                    <i class="ti ti-trash me-1"></i> 刪除
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-center">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<script type="module">
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: '確定要刪除此會員嗎？',
                text: "這個動作是不可逆的，包含他的頭像與資料將被永久刪除！",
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
