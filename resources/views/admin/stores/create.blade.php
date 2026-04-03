@extends('layouts.app')

@section('title', '新增店家資訊 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.stores.index') }}">店家與分店管理</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">新增店家</a></li>
            </ol>
        </div>
        <h2 class="page-title">新增店家資訊</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.stores.index') }}" class="btn btn-link text-secondary">
            <i class="ti ti-arrow-left me-2"></i> 返回列表
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards justify-content-center">
    <div class="col-lg-8">
        <form class="card" action="{{ route('admin.stores.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-header">
                <h3 class="card-title">填寫基本資料</h3>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">店家名稱</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="例如：台北站前店" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">分店代號</label>
                        <input type="text" class="form-control @error('branch_code') is-invalid @enderror" name="branch_code" value="{{ old('branch_code') }}" placeholder="例如：TPE-01">
                        @error('branch_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">聯絡電話</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="02-12345678">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">營業狀態</label>
                        <label class="form-check form-switch mt-2">
                            <input class="form-check-input" type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                            <span class="form-check-label">新增後立即啟用營業</span>
                        </label>
                    </div>

                    <div class="col-12">
                        <label class="form-label">實體地址</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address') }}" placeholder="輸入完整地址">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">實體照片上傳</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept=".jpg,.jpeg,.png,.webp,.heic">
                        <small class="form-hint text-muted mt-2">
                            <i class="ti ti-info-circle"></i> 支援 iOS 拍攝的 HEIC 格式，系統將於背景自動轉為輕量化的 WebP 格式。限制最大 5MB。
                        </small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">店家簡介 / 營業時間</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4" placeholder="平日 10:00 - 22:00&#10;假日 11:00 - 23:00...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <div class="d-flex">
                    <a href="{{ route('admin.stores.index') }}" class="btn btn-link">取消</a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <i class="ti ti-device-floppy me-2"></i> 建立店家
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
