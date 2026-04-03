@if (session('status_callout'))
    <div class="alert alert-important alert-info alert-dismissible" role="alert">
        <div class="d-flex">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path><path d="M12 9h.01"></path><path d="M11 12h1v4h1"></path></svg>
            </div>
            <div>{{ session('status_callout') }}</div>
        </div>
        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
@endif

<script type="module">
    // 確保 DOM 載入後執行
    document.addEventListener("DOMContentLoaded", function() {

        // 1. 一般操作回饋 (Toasts)：右上角，3秒後消失
        @if (session('toast_success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('toast_success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @endif

        // 2. 關鍵操作確認/錯誤 (SweetAlert2 阻塞式彈窗)
        @if (session('swal_error'))
            Swal.fire({
                icon: 'error',
                title: '操作失敗',
                text: '{{ session('swal_error') }}',
                confirmButtonColor: '#206bc4', // 對齊 Tabler 主題色
            });
        @endif

        @if (session('swal_warning'))
            Swal.fire({
                icon: 'warning',
                title: '請注意',
                text: '{{ session('swal_warning') }}',
                confirmButtonColor: '#f76707',
            });
        @endif
    });
</script>
