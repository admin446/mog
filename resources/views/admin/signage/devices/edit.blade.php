@extends('layouts.app')

@section('title', '編輯設備 - MOG')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.signage.devices.index') }}">看板設備管理</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">編輯設備</a></li>
            </ol>
        </div>
        <h2 class="page-title">編輯設備：{{ $device->name }}</h2>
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
        <form class="card" action="{{ route('admin.signage.devices.update', $device) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-header">
                <h3 class="card-title">修改設備配置</h3>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label required">設備名稱</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $device->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">設備配對碼</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="ti ti-lock"></i>
                            </span>
                            <input type="text" class="form-control bg-light" value="{{ $device->pairing_code }}" readonly>
                        </div>
                        <small class="form-hint">配對碼為硬體綁定唯一標識，不可更改。</small>
                    </div>

                    <div class="col-12 border-top pt-3 mt-4">
                        <label class="form-label">指派設備群組</label>
                        <select class="form-select @error('group_id') is-invalid @enderror" name="group_id">
                            <option value="">-- 暫不指派 (顯示預設待機畫面) --</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" @selected(old('group_id', $device->group_id) == $group->id)>
                                    {{ $group->name }} {{ $group->store ? '('.$group->store->name.')' : '(跨店全域群組)' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-hint text-muted mt-2">
                            <i class="ti ti-info-circle"></i> 變更群組後，實體看板將會在下次心跳同步（約 30-60 秒內）自動切換至新群組的播放清單。
                        </small>
                        @error('group_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mt-4">
                        <div class="card bg-light-lt">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-secondary small">目前狀態</div>
                                        <div class="mt-1">
                                            @if($device->is_online)
                                                <span class="badge bg-green-lt">連線中</span>
                                            @else
                                                <span class="badge bg-secondary-lt">離線</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-secondary small">最後心跳同步</div>
                                        <div class="mt-1 font-weight-medium">
                                            {{ $device->last_heartbeat_at ? $device->last_heartbeat_at->format('Y-m-d H:i:s') : '無紀錄' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <div class="d-flex">
                    <a href="{{ route('admin.signage.devices.index') }}" class="btn btn-link">取消</a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <i class="ti ti-device-floppy me-2"></i> 儲存變更
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
