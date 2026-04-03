@extends('layouts.app')

@section('title', '目錄資源：' . $folder)

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="mb-1">
                <ol class="breadcrumb" aria-label="breadcrumbs">
                    <li class="breadcrumb-item"><a href="{{ route('admin.signage.media.index') }}">媒體庫</a></li>
                    <li class="breadcrumb-item active">{{ $folder }}</li>
                </ol>
            </div>
            <h2 class="page-title">目錄資源 (Folder Content)</h2>
            <div class="text-secondary mt-1">目前所在目錄：{{ $folder }}</div>
        </div>
        <div class="col-auto ms-auto d-print-none">
            <a href="{{ route('admin.signage.media.upload.page', $folder) }}" class="btn btn-primary">
                <i class="ti ti-cloud-upload me-2"></i>
                上傳檔案
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-hover">
                <thead>
                    <tr>
                        <th class="w-1">預覽</th>
                        <th>檔名</th>
                        <th>類型</th>
                        <th>大小</th>
                        <th>解析度</th>
                        <th>時長</th>
                        <th>最後修改時間</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($files as $file)
                        <tr>
                            <td>
                                {{-- 點擊頭像觸發預覽 --}}
                                <a href="javascript:void(0)" onclick="previewMedia('{{ $file['url'] }}', '{{ $file['extension'] }}', '{{ $file['name'] }}')" class="text-decoration-none">
                                    @if ($file['extension'] === 'mp4')
                                        <span class="avatar bg-dark-lt text-white cursor-pointer"><i class="ti ti-movie"></i></span>
                                    @elseif($file['is_image'])
                                        <span class="avatar cursor-pointer" style="background-image: url({{ $file['url'] }})"></span>
                                    @else
                                        <span class="avatar bg-secondary-lt cursor-pointer"><i class="ti ti-music"></i></span>
                                    @endif
                                </a>
                            </td>
                            <td class="text-body fw-medium">
                                <a href="javascript:void(0)" onclick="previewMedia('{{ $file['url'] }}', '{{ $file['extension'] }}', '{{ $file['name'] }}')" class="text-decoration-none">
                                    {{ $file['name'] }}
                                </a>
                            </td>
                            <td class="text-secondary text-uppercase">{{ $file['extension'] }}</td>
                            <td class="text-secondary">{{ $file['size'] }}</td>
                            <td class="text-secondary">{{ $file['resolution'] }}</td>
                            <td class="text-secondary">{{ $file['duration'] === '-' ? '--' : $file['duration'] }}</td>
                            <td class="text-secondary">{{ $file['last_modified'] }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-nowrap">

                                    {{-- 1. 基礎操作區 --}}
                                    <div class="btn-list flex-nowrap">
                                        <button type="button" class="btn btn-sm btn-icon btn-ghost-primary" title="預覽檔案" onclick="previewMedia('{{ $file['url'] }}', '{{ $file['extension'] }}', '{{ $file['name'] }}')">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                        <a href="{{ $file['url'] }}" download="{{ $file['name'] }}" class="btn btn-sm btn-icon btn-ghost-primary" title="下載檔案">
                                            <i class="ti ti-download"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-icon btn-ghost-primary" title="重新命名" onclick="promptRenameFile('{{ $folder }}', '{{ $file['name'] }}')">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                    </div>

                                    {{-- 2. 轉檔壓縮區 (簡化為單一按鈕，觸發 SweetAlert) --}}
                                    <div class="btn-list flex-nowrap">
                                        @if ($file['is_image'])
                                            <button type="button" class="btn btn-sm btn-icon btn-ghost-success" title="圖片壓縮" onclick="promptProcessMedia('compress_image', '{{ $folder . '/' . $file['name'] }}', 'image')">
                                                <i class="ti ti-photo-down"></i>
                                            </button>
                                        @elseif ($file['extension'] === 'mp4')
                                            <button type="button" class="btn btn-sm btn-icon btn-ghost-success" title="影片轉檔" onclick="promptProcessMedia('transcode_video', '{{ $folder . '/' . $file['name'] }}', 'video')">
                                                <i class="ti ti-video"></i>
                                            </button>
                                        @elseif (in_array($file['extension'], ['mp3', 'wav']))
                                            <button type="button" class="btn btn-sm btn-icon btn-ghost-success" title="音檔壓縮" onclick="promptProcessMedia('transcode_audio', '{{ $folder . '/' . $file['name'] }}', 'audio')">
                                                <i class="ti ti-music"></i>
                                            </button>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </div>

                                    {{-- 3. 刪除區 --}}
                                    <button type="button" class="btn btn-sm btn-icon btn-ghost-danger" title="刪除檔案" onclick="confirmDeleteFile('{{ $folder . '/' . $file['name'] }}')">
                                        <i class="ti ti-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan=\"8\" class=\"text-center py-5 text-secondary\">此目錄尚無檔案</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 隱藏的刪除表單 --}}
    <form id="delete-file-form" action="{{ route('admin.signage.media.destroy') }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
        <input type="hidden" name="type" value="file">
        <input type="hidden" name="item_path" id="delete-file-path">
    </form>

    {{-- 隱藏的重新命名表單 --}}
    <form id="rename-file-form" action="{{ route('admin.signage.media.rename') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="type" value="file">
        <input type="hidden" name="old_path" id="rename-file-old-path">
        <input type="hidden" name="new_name" id="rename-file-new-name">
    </form>

    {{-- 隱藏的轉檔處理表單 --}}
    <form id="process-file-form" action="{{ route('admin.signage.media.process') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="file_path" id="process-file-path">
        <input type="hidden" name="action" id="process-action">
        <input type="hidden" name="quality" id="process-quality">
    </form>

@endsection

@section('scripts')
    <script>
        // --- 預覽媒體邏輯 ---
        function previewMedia(url, ext, name) {
            const isVideo = ['mp4'].includes(ext);
            const isAudio = ['mp3', 'wav'].includes(ext);

            if (isVideo) {
                Swal.fire({
                    title: name,
                    html: `<video controls autoplay style="max-width: 100%; max-height: 60vh; border-radius: 8px;"><source src="${url}" type="video/mp4"></video>`,
                    width: '800px',
                    showConfirmButton: false,
                    showCloseButton: true,
                });
            } else if (isAudio) {
                Swal.fire({
                    title: name,
                    html: `<audio controls autoplay style="width: 100%;"><source src="${url}"></audio>`,
                    showConfirmButton: false,
                    showCloseButton: true,
                });
            } else {
                Swal.fire({
                    title: name,
                    imageUrl: url,
                    imageAlt: name,
                    width: 'auto',
                    imageWidth: '100%',
                    showConfirmButton: false,
                    showCloseButton: true,
                });
            }
        }

        // --- 刪除檔案邏輯 ---
        function confirmDeleteFile(filePath) {
            Swal.fire({
                title: '確定要刪除此檔案？',
                text: "刪除後將無法復原！",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d63939',
                cancelButtonColor: '#6c7a91',
                confirmButtonText: '是的，刪除它！',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-file-path').value = filePath;
                    document.getElementById('delete-file-form').submit();
                }
            })
        }

        // --- 重新命名檔案邏輯 ---
        function promptRenameFile(folder, oldName) {
            Swal.fire({
                title: '重新命名檔案',
                input: 'text',
                inputValue: oldName,
                inputPlaceholder: '請輸入新檔名 (包含副檔名)',
                showCancelButton: true,
                confirmButtonColor: '#206bc4',
                cancelButtonColor: '#6c7a91',
                confirmButtonText: '確認修改',
                cancelButtonText: '取消',
                inputValidator: (value) => {
                    if (!value) return '檔名不能為空！';
                    if (value === oldName) return '名稱沒有改變！';
                    if (!value.includes('.')) return '請保留副檔名 (例如 .jpg 或 .mp4)';
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('rename-file-old-path').value = folder + '/' + oldName;
                    document.getElementById('rename-file-new-name').value = result.value;
                    document.getElementById('rename-file-form').submit();
                }
            });
        }

        // --- 轉檔與壓縮邏輯 (動態生成選項) ---
        function promptProcessMedia(action, filePath, type) {
            let options = {};
            let popupTitle = '';

            // 根據檔案類型定義選項
            if (type === 'image') {
                popupTitle = '選擇圖片壓縮解析度';
                options = { '1080p': '1080p (長邊 1920)', '720p': '720p (長邊 1280)' };
            } else if (type === 'video') {
                popupTitle = '選擇影片轉檔解析度';
                options = { '1080p': '1080p FHD (高畫質)', '720p': '720p HD (省流量)' };
            } else if (type === 'audio') {
                popupTitle = '選擇音檔壓縮音質';
                options = { '256k': '256 Kbps (高音質)', '128k': '128 Kbps (標準音質)' };
            }

            Swal.fire({
                title: popupTitle,
                text: '處理完成後將自動取代原檔案。',
                input: 'radio',
                inputOptions: options,
                inputValidator: (value) => {
                    if (!value) {
                        return '請選擇一種處理規格！';
                    }
                },
                showCancelButton: true,
                confirmButtonColor: '#2fb344',
                cancelButtonColor: '#6c7a91',
                confirmButtonText: '送出背景處理',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('process-file-path').value = filePath;
                    document.getElementById('process-action').value = action;
                    document.getElementById('process-quality').value = result.value;
                    document.getElementById('process-file-form').submit();
                }
            });
        }
    </script>
@endsection
