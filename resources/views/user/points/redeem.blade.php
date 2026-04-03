@extends('layouts.app')

@section('title', '序號兌換 - Music Of Game')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <h2 class="page-title">點數卡 / 序號兌換</h2>
            <div class="text-secondary mt-1">請輸入您實體點數卡或活動取得的 16 碼兌換序號。</div>
        </div>
    </div>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="card bg-primary text-primary-fg mb-4">
                <div class="card-stamp">
                    <div class="card-stamp-icon bg-white text-primary">
                        <i class="ti ti-coin" style="font-size: 3rem;"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">目前錢包餘額</h3>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ number_format($wallet->balance) }}</div>
                        <div class="me-auto">點</div>
                    </div>
                </div>
            </div>

            <form class="card" action="{{ route('user.points.redeem.post') }}" method="POST">
                @csrf
                <div class="card-body p-4 p-md-5 text-center">
                    <i class="ti ti-ticket text-secondary mb-3" style="font-size: 4rem;"></i>
                    <h3 class="mb-3">輸入您的兌換序號</h3>

                    <div class="mb-4">
                        <input type="text"
                            class="form-control form-control-lg text-center fw-bold text-uppercase @error('code') is-invalid @enderror"
                            name="code" value="{{ old('code') }}" placeholder="例如：MOS-A1B2-C3D4-E5F6"
                            autocomplete="off" required autofocus oninput="this.value = this.value.toUpperCase()">

                        @error('code')
                            <div class="invalid-feedback mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-secondary text-sm mb-4 text-start">
                        <ul class="mb-0">
                            <li>序號大小寫不拘，系統會自動轉換。</li>
                            <li>每組序號僅限兌換一次，兌換後將立即存入上方錢包。</li>
                            <li>若多次嘗試錯誤序號，系統可能會暫時鎖定您的兌換功能。</li>
                        </ul>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="ti ti-check me-2"></i> 立即兌換
                    </button>
                </div>
            </form>
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">最近兌換紀錄</h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>兌換時間</th>
                                <th>說明</th>
                                <th>獲得點數</th>
                                <th>狀態</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td class="text-secondary">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                                    <td>
                                        {{ $log->description }} {{-- 這裡會顯示 "點數卡/序號兌換 (序號: XXX)" --}}
                                    </td>
                                    <td>
                                        <span class="text-success fw-bold">+{{ number_format($log->amount) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-lt">已完成</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary">
                                        目前尚無兌換紀錄
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($logs->hasPages())
                    <div class="card-footer">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
