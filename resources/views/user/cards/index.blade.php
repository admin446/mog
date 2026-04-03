@extends('layouts.app')

@section('title', '卡片管理 - Music Of Game')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <h2 class="page-title">我的卡片管理</h2>
            <div class="text-secondary mt-1">檢視您目前已綁定的 AIME / Amusement IC 卡片狀態。</div>
        </div>
        <div class="col-auto ms-auto">
            <div class="btn-list">
                <a href="{{ route('user.cards.create_manual') }}" class="btn btn-outline-primary">
                    <i class="ti ti-pencil me-2"></i> 手動綁定
                </a>
                <a href="{{ route('user.cards.create_advanced') }}" class="btn btn-primary">
                    <i class="ti ti-usb me-2"></i> 讀卡機感應
                </a>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="row row-cards">
        @forelse($cards as $card)
            <div class="col-sm-6 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="avatar bg-purple-lt me-3"><i class="ti ti-device-nfc"></i></span>
                            <div>
                                <div class="fw-bold fs-3">{{ $card->name ?? '未命名卡片' }}</div>
                                <div class="text-secondary text-sm">Amusement IC</div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div>
                                <div class="text-secondary text-xs">Access Code (卡面號碼)</div>
                                <div class="font-monospace text-primary">
                                    {{ $card->access_code ? substr($card->access_code, 0, 4) . ' **** **** **** ' . substr($card->access_code, -4) : '---' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-secondary text-xs">UID (晶片內碼)</div>
                                <div class="font-monospace text-muted">
                                    {{ $card->uid ? strtoupper(substr($card->uid, 0, 4)) . ' ******** ' . strtoupper(substr($card->uid, -4)) : '---' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent text-end mt-auto">
                        <form action="{{ route('user.cards.destroy', $card) }}" method="POST"
                            class="d-inline form-delete-card">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete">
                                <i class="ti ti-trash me-1"></i> 解除綁定
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty">
                    <div class="empty-icon"><i class="ti ti-credit-card" style="font-size: 3rem;"></i></div>
                    <p class="empty-title">尚未綁定卡片</p>
                    <p class="empty-subtitle text-secondary">請點擊右上方按鈕開始綁定您的第一張遊戲卡。</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 綁定所有刪除按鈕的點擊事件
            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('form');

                    // 呼叫 SweetAlert2 進行關鍵操作確認
                    if (window.Swal) {
                        window.Swal.fire({
                            title: '確定要解除綁定嗎？',
                            text: '解除後，您將無法使用此卡片進行遊戲機台登入與驗證。',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: '是的，解除綁定',
                            cancelButtonText: '取消'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit(); // 確認後才送出表單
                            }
                        });
                    } else {
                        // Fallback (以防萬一 Swal 沒載入)
                        if (confirm('確定要解除綁定嗎？')) {
                            form.submit();
                        }
                    }
                });
            });
        });
    </script>
@endsection
