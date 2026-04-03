@extends('layouts.app')

@section('title', '編輯店家 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.stores.index') }}">店家與分店管理</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">編輯店家</a></li>
            </ol>
        </div>
        <h2 class="page-title">編輯店家：{{ $store->name }}</h2>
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
        <form class="card" action="{{ route('admin.stores.update', $store) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-header">
                <h3 class="card-title">修改基本資料</h3>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">店家名稱</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $store->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">分店代號</label>
                        <input type="text" class="form-control @error('branch_code') is-invalid @enderror" name="branch_code" value="{{ old('branch_code', $store->branch_code) }}">
                        @error('branch_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">聯絡電話</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $store->phone) }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">營業狀態</label>
                        <label class="form-check form-switch mt-2">
                            <input class="form-check-input" type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $store->is_active ? '1' : '0') == '1' ? 'checked' : '' }}>
                            <span class="form-check-label">目前是否營業中</span>
                        </label>
                    </div>

                    <div class="col-12">
                        <label class="form-label">實體地址</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $store->address) }}">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 border-top pt-3 mt-4">
                        <label class="form-label">更新實體照片</label>

                        @if($store->image_path)
                            <div class="d-flex align-items-center mb-3">
                                <span class="avatar avatar-xl rounded border me-3" style="background-image: url('{{ asset('storage/'.$store->image_path) }}')"></span>
                                <div>
                                    <div class="text-secondary mb-1">目前已上傳的照片</div>
                                    <div class="text-muted small">若不需更改，請留空即可。</div>
                                </div>
                            </div>
                        @endif

                        <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept=".jpg,.jpeg,.png,.webp,.heic">
                        <small class="form-hint text-muted mt-2">
                            <i class="ti ti-info-circle"></i> 上傳新照片將會覆蓋舊有照片。支援 HEIC/JPG/PNG 格式。
                        </small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 border-top pt-3 mt-4">
                        <label class="form-label">店家簡介 / 營業時間</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4">{{ old('description', $store->description) }}</textarea>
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
                        <i class="ti ti-device-floppy me-2"></i> 儲存變更
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
