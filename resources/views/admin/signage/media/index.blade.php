@extends('layouts.app')

@section('title', '媒體庫管理')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <h2 class="page-title">媒體庫管理</h2>
            <div class="text-secondary mt-1">管理看板所需的各種媒體目錄。</div>
        </div>
        <div class="col-auto ms-auto">
            <button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#offcanvas-folder">
                <i class="ti ti-folder-plus me-2"></i> 建立新目錄
            </button>
        </div>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-hover">
                <thead>
                    <tr>
                        <th class="w-1"></th>
                        <th>目錄名稱</th>
                        <th>檔案數量</th>
                        <th>最後修改</th>
                        <th class="w-1"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($directories as $dir)
                        <tr>
                            <td><i class="ti ti-folder-filled text-yellow fs-2"></i></td>
                            <td><a href="{{ route('admin.signage.media.list', $dir['name']) }}"
                                    class="text-body fw-medium text-decoration-none">{{ $dir['name'] }}</a></td>
                            <td class="text-secondary">{{ $dir['file_count'] }} 檔案 ({{ $dir['total_size'] }})</td>
                            <td class="text-secondary">{{ $dir['last_modified'] }}</td>
                            <td class="text-end">
                                <div class="btn-list flex-nowrap justify-content-end">
                                    <button class="btn btn-icon btn-ghost-secondary"
                                        onclick="promptRenameFolder('{{ $dir['name'] }}')">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <button class="btn btn-icon btn-ghost-danger"
                                        onclick="confirmDeleteFolder('{{ $dir['name'] }}')">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Offcanvas 建立新目錄 --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvas-folder">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title">建立新目錄</h2>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <form action="{{ route('admin.signage.media.folder.create') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">目錄名稱</label>
                    <input type="text" name="folder_name" class="form-control" placeholder="例如：活動素材" required
                        autofocus>
                </div>
                <button type="submit" class="btn btn-primary w-100">確認建立</button>
            </form>
        </div>
    </div>

    {{-- 隱藏的刪除表單 --}}
    <form id="rename-folder-form" action="{{ route('admin.signage.media.rename') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="type" value="directory">
        <input type="hidden" name="old_path" id="rename-old-path">
        <input type="hidden" name="new_name" id="rename-new-name">
    </form>
@endsection

@section('scripts')
    <script>
        // 1. 刪除目錄 (全中文)
        function confirmDeleteFolder(folderName) {
            Swal.fire({
                title: '確定要刪除整個目錄？',
                text: `這將會刪除「${folderName}」內的所有檔案，且無法復原！`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d63939',
                cancelButtonColor: '#6c7a91',
                confirmButtonText: '是的，確認刪除',
                cancelButtonText: '取消操作'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-folder-path').value = folderName;
                    document.getElementById('delete-folder-form').submit();
                }
            })
        }

        // 2. 重新命名目錄 (全中文 + SweetAlert2 Input)
        function promptRenameFolder(oldName) {
            Swal.fire({
                title: '重新命名目錄',
                input: 'text',
                inputValue: oldName,
                inputPlaceholder: '請輸入新目錄名稱',
                showCancelButton: true,
                confirmButtonColor: '#206bc4',
                cancelButtonColor: '#6c7a91',
                confirmButtonText: '確認修改',
                cancelButtonText: '取消',
                inputValidator: (value) => {
                    if (!value) return '目錄名稱不能為空！';
                    if (value === oldName) return '名稱沒有改變！';
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('rename-old-path').value = oldName;
                    document.getElementById('rename-new-name').value = result.value;
                    document.getElementById('rename-folder-form').submit();
                }
            });
        }
    </script>
@endsection
