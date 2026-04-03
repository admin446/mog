@extends('layouts.app')

@section('title', '新增等級 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.levels.index') }}">會員等級管理</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">新增等級</a></li>
            </ol>
        </div>
        <h2 class="page-title">新增會員等級</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.levels.index') }}" class="btn btn-link text-secondary">
            <i class="ti ti-arrow-left me-2"></i> 返回列表
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <form class="card" action="{{ route('admin.levels.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label required">等級名稱</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="例如：一般會員, VIP, VVIP" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label required">達成門檻 (累積點數或消費額)</label>
                    <div class="input-group">
                        <input type="number" class="form-control @error('requirement_points') is-invalid @enderror" name="requirement_points" value="{{ old('requirement_points', 0) }}" min="0" required>
                        <span class="input-group-text">點</span>
                    </div>
                    <small class="form-hint mt-2">當會員的累積數值達到此門檻時，符合升級條件。</small>
                    @error('requirement_points')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label required">Tabler 視覺色標</label>
                    <select class="form-select @error('color_code') is-invalid @enderror" name="color_code" required>
                        <option value="" disabled selected>請選擇顏色標籤...</option>
                        @foreach($colors as $code => $colorName)
                            <option value="{{ $code }}" {{ old('color_code') == $code ? 'selected' : '' }}>
                                {{ $colorName }} ({{ $code }})
                            </option>
                        @endforeach
                    </select>
                    @error('color_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="card-footer text-end">
                <a href="{{ route('admin.levels.index') }}" class="btn btn-link link-secondary me-2">取消</a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-2"></i> 建立等級
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
