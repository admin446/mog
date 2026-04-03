@extends('layouts.app')

@section('title', '上傳媒體')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">媒體上傳</h2>
        <div class="text-secondary mt-1">目標目錄：{{ $folder }}</div>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.signage.media.list', $folder) }}" class="btn btn-link">
            完成並返回清單
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="alert alert-info">
            <i class="ti ti-info-circle me-2"></i>
            支援多檔案拖曳上傳。檔案大小限制 50MB。
        </div>

        {{-- 前端渲染安全：x-ref 與全域組件初始化 --}}
        <div x-data="mediaUploader('{{ $folder }}')" wire:ignore>
            <input type="file" x-ref="pondInput" multiple data-allow-reorder="true">
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('mediaUploader', (folderName) => ({
        init() {
            if (typeof window.FilePond === 'undefined') {
                console.error("FilePond 未載入，請確認是否已在 app.js 中註冊。");
                return;
            }

            window.FilePond.create(this.$refs.pondInput, {
                labelIdle: '拖曳檔案到此處，或 <span class="filepond--label-action">點擊瀏覽</span>',
                acceptedFileTypes: ['image/jpeg', 'image/png', 'image/webp', 'video/mp4'],
                maxFileSize: '100MB',
                allowMultiple: true,
                server: {
                    process: (fieldName, file, metadata, load, error, progress, abort) => {
                        const formData = new FormData();
                        formData.append('file', file, file.name);
                        //formData.append(fieldName, file, file.name);
                        formData.append('current_path', folderName);

                        const request = new XMLHttpRequest();
                        request.open('POST', '{{ route('admin.signage.media.upload') }}');
                        request.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                        request.setRequestHeader('Accept', 'application/json');

                        request.upload.onprogress = (e) => {
                            progress(e.lengthComputable, e.loaded, e.total);
                        };

                        request.onload = function() {
                            if (request.status >= 200 && request.status < 300) {
                                load(request.responseText);
                            } else {
                                error('上傳失敗');
                            }
                        };
                        request.send(formData);

                        return { abort: () => { request.abort(); abort(); } };
                    }
                }
            });
        }
    }));
});
</script>

<style>
/* 微調 FilePond 樣式以貼合 Tabler 主題 */
.filepond--drop-label { color: var(--tblr-body-color); }
.filepond--panel-root { background-color: var(--tblr-bg-surface); border: 2px dashed var(--tblr-border-color); }
</style>
@endsection
