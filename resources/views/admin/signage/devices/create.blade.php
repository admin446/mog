@extends('layouts.app')

@section('title', '配對新設備 - MOG')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.signage.devices.index') }}">看板設備管理</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">配對新設備</a></li>
            </ol>
        </div>
        <h2 class="page-title">配對新設備</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.signage.devices.index') }}" class="btn btn-link text-secondary">
            <i class="ti ti-arrow-left me-2"></i> 返回列表
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards justify-content-center">
    <div class="col-lg-8">
        <form class="card" action="{{ route('admin.signage.devices.store') }}" method="POST">
            @csrf

            <div class="card-header">
                <h3 class="card-title">輸入設備綁定資訊</h3>
            </div>

            <div class="card-body">
                <div class="alert alert-info" role="alert">
                    <div class="d-flex">
                        <div>
                            <i class="ti ti-info-circle icon alert-icon"></i>
                        </div>
                        <div>
                            <strong>如何取得配對碼？</strong><br>
                            請先在實體看板（電視機）開啟播放器網址，畫面上將會顯示一組隨機的 8 碼英文與數字組合，請將其輸入於下方。
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">設備名稱</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="例如：台北站前店-1樓結帳櫃檯" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label required">配對碼 (8 碼)</label>
                        <input type="text" class="form-control text-uppercase @error('pairing_code') is-invalid @enderror" name="pairing_code" value="{{ old('pairing_code') }}" maxlength="8" placeholder="例如：A1B2C3D4" required>
                        @error('pairing_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">指派設備群組</label>
                        <select class="form-select @error('group_id') is-invalid @enderror" name="group_id">
                            <option value="">-- 暫不指派 (保持閒置畫面) --</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" @selected(old('group_id') == $group->id)>
                                    {{ $group->name }} {{ $group->store ? '('.$group->store->name.')' : '(跨店全域群組)' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-hint text-muted mt-2">
                            若暫不指派群組，設備配對成功後將持續顯示系統預設的待機畫面。
                        </small>
                        @error('group_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <div class="d-flex">
                    <a href="{{ route('admin.signage.devices.index') }}" class="btn btn-link">取消</a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <i class="ti ti-link me-2"></i> 確認配對
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
