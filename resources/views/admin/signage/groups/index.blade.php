@extends('layouts.app')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    設備群組管理
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('admin.signage.groups.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                        <i class="ti ti-plus"></i> 新增群組
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>群組名稱</th>
                            <th>所屬門店</th>
                            <th>綁定版型</th>
                            <th>設備數量</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($groups as $group)
                            <tr>
                                <td>
                                    <div class="d-flex py-1 align-items-center">
                                        <span class="avatar me-2"><i class="ti ti-devices"></i></span>
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $group->name }}</div>
                                            <div class="text-muted"><a href="#" class="text-reset">{{ Str::limit($group->description, 20) }}</a></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($group->store)
                                        <span class="badge bg-blue-lt">{{ $group->store->name }}</span>
                                    @else
                                        <span class="badge bg-secondary-lt">跨店全域群組</span>
                                    @endif
                                </td>
                                <td>{{ $group->layout->name ?? '尚未綁定' }}</td>
                                <td>{{ $group->devices()->count() }} 台</td>
                                <td>
                                    <form action="{{ route('admin.signage.groups.destroy', $group) }}" method="POST" class="d-inline" x-data @submit.prevent="
                                        window.Swal.fire({
                                            title: '確定要刪除此群組嗎？',
                                            text: '刪除後無法恢復，且需確保群組內無綁定設備！',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#d33',
                                            cancelButtonColor: '#3085d6',
                                            confirmButtonText: '是的，刪除！',
                                            cancelButtonText: '取消'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                $el.submit();
                                            }
                                        })
                                    ">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-icon" aria-label="刪除">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">目前沒有任何群組資料。</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                {{ $groups->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
