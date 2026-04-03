@extends('layouts.app')

@section('title', '填寫報修單 - Music Of Game')

@section('page-header')
<div class="page-header d-print-none m-0"> {{-- 加上 m-0 確保外層不產生位移 --}}
    <div class="container-xl">
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('user.repairs.index') }}">我的報修紀錄</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">填寫報修單</a></li>
            </ol>
        </div>
        <h2 class="page-title">線上設備報修</h2>
    </div>
</div>
</div>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">


        <div class="alert alert-info" role="alert">
            <div class="d-flex">
                <div><i class="ti ti-info-circle alert-icon"></i></div>
                <div>
                    <h4 class="alert-title">報修流程說明</h4>
                    <div class="text-secondary">請選擇發生問題的店家，並提供詳細的狀況描述。建議您直接使用手機拍攝故障畫面或短影片，能幫助維修人員更快掌握狀況。</div>
                </div>
            </div>
        </div>

        <form class="card" action="{{ route('user.repairs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">

                <div class="mb-4">
                    <label class="form-label required">1. 發生地點 (選擇店家)</label>
                    <select class="form-select form-select-lg @error('store_id') is-invalid @enderror" name="store_id" required>
                        <option value="" disabled selected>請選擇分店...</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ old('store_id') == $store->id ? 'selected' : '' }}>
                                {{ $store->name }} {{ $store->branch_code ? '('.$store->branch_code.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('store_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label required">2. 故障設備名稱</label>
                    <input type="text" class="form-control form-control-lg @error('device_name') is-invalid @enderror" name="device_name" value="{{ old('device_name') }}" placeholder="例如：1號麥克風、點歌機、冷氣..." required>
                    @error('device_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label required">3. 報修原因與詳細描述</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="5" placeholder="請盡可能詳細描述您遇到的問題（例如：開機後沒有畫面、麥克風完全沒聲音...）" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">4. 拍攝現場照片或影片 (選填)</label>

                    <div class="border rounded p-3 bg-body-tertiary text-center">
                        <i class="ti ti-camera mb-2 text-secondary" style="font-size: 2rem;"></i>
                        <input type="file" class="form-control mt-2 @error('media') is-invalid @enderror" name="media" accept="image/*,video/*" capture="environment">
                        <small class="form-hint mt-2 text-start">
                            支援上傳圖片 (JPG, PNG, HEIC) 或短影片 (MP4, MOV)。最大限制 100MB。若使用手機操作，點擊按鈕可直接開啟相機。
                        </small>
                        @error('media')
                            <div class="invalid-feedback text-start mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>
            <div class="card-footer bg-transparent text-end">
                <button type="submit" class="btn btn-primary btn-lg w-100 w-md-auto">
                    <i class="ti ti-send me-2"></i> 送出報修單
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
