@extends('layouts.app')

@section('title', '批次產生序號 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.serial-codes.index') }}">點數卡 / 序號管理</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">批次產生</a></li>
            </ol>
        </div>
        <h2 class="page-title">批次產生序號</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.serial-codes.index') }}" class="btn btn-link text-secondary">
            <i class="ti ti-arrow-left me-2"></i> 返回列表
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards justify-content-center">
    <div class="col-lg-6 col-md-8">
        <form class="card" action="{{ route('admin.serial-codes.store') }}" method="POST">
            @csrf

            <div class="card-header border-bottom-0 pt-4 pb-0 text-center d-block">
                <i class="ti ti-ticket text-primary mb-2" style="font-size: 3rem;"></i>
                <h3 class="card-title fs-2">設定序號規格</h3>
            </div>

            <div class="card-body">
                <div class="mb-4">
                    <label class="form-label required">要產生的數量 (張/組)</label>
                    <input type="number" class="form-control form-control-lg @error('quantity') is-invalid @enderror"
                           name="quantity" value="{{ old('quantity', 10) }}" min="1" max="1000" required>
                    <small class="form-hint mt-2">為了確保系統效能，一次最多允許產生 1,000 組序號。</small>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label required">每組面額 (點數)</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text"><i class="ti ti-coin"></i></span>
                        <input type="number" class="form-control @error('points') is-invalid @enderror"
                               name="points" value="{{ old('points', 100) }}" min="1" required>
                        <span class="input-group-text">點</span>
                    </div>
                    @error('points')
                        <div class="invalid-feedback mt-2 d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">使用期限 (選填)</label>
                    <input type="date" class="form-control form-control-lg @error('expires_at') is-invalid @enderror"
                           name="expires_at" value="{{ old('expires_at') }}" min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}">
                    <small class="form-hint mt-2">若留空，則代表此批序號「永久有效」。</small>
                    @error('expires_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="card-footer bg-transparent text-end">
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="ti ti-settings-code me-2"></i> 開始產生序號
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
