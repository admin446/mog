@extends('layouts.app')

@section('title', '處理報修單 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.repairs.index') }}">報修單管理</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">處理單號 #REP-{{ str_pad($repairRequest->id, 5, '0', STR_PAD_LEFT) }}</a></li>
            </ol>
        </div>
        <h2 class="page-title">
            處理報修單
            @php $badge = $repairRequest->status_badge; @endphp
            <span class="badge {{ $badge['color'] }} text-white ms-3 align-middle fs-5">{{ $badge['label'] }}</span>
        </h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.repairs.index') }}" class="btn btn-link text-secondary">
            <i class="ti ti-arrow-left me-2"></i> 返回列表
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-info-square rounded text-primary me-2"></i> 報修內容詳情</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">發生店家</div>
                        <div class="datagrid-content">{{ $repairRequest->store->name }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">通報人員</div>
                        <div class="datagrid-content">
                            <div class="d-flex align-items-center">
                                <span class="avatar avatar-xs me-2 rounded-circle" style="background-image: url('{{ $repairRequest->user->avatar_path ? asset('storage/'.$repairRequest->user->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($repairRequest->user->name).'&background=random' }}')"></span>
                                {{ $repairRequest->user->name }}
                            </div>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">通報時間</div>
                        <div class="datagrid-content">{{ $repairRequest->created_at->format('Y-m-d H:i') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">故障設備名稱</div>
                        <div class="datagrid-content fw-bold text-danger">{{ $repairRequest->device_name }}</div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="text-secondary fw-bold mb-2">損壞狀況描述：</div>
                    <div class="p-3 bg-body-tertiary rounded border">
                        {!! nl2br(e($repairRequest->description)) !!}
                    </div>
                </div>

                @if($repairRequest->image_path)
                    <div class="mt-4">
                        <div class="text-secondary fw-bold mb-2">現場附圖：</div>
                        <a href="{{ asset('storage/'.$repairRequest->image_path) }}" target="_blank" title="點擊檢視大圖">
                            <img src="{{ asset('storage/'.$repairRequest->image_path) }}" alt="報修照片" class="img-fluid rounded border shadow-sm" style="max-height: 400px; object-fit: contain;">
                        </a>
                    </div>
                @else
                    <div class="mt-4 p-3 border rounded text-center text-muted bg-body-tertiary">
                        <i class="ti ti-photo-off mb-2 fs-2"></i><br>
                        通報人未附上現場照片
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <form class="card" action="{{ route('admin.repairs.update-status', $repairRequest) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-header bg-primary-lt">
                <h3 class="card-title"><i class="ti ti-tool me-2"></i> 維修進度更新</h3>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <label class="form-label required">更改處理狀態</label>
                    <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                        <option value="pending" {{ $repairRequest->status === 'pending' ? 'selected' : '' }}>🔴 待處理 (Pending)</option>
                        <option value="processing" {{ $repairRequest->status === 'processing' ? 'selected' : '' }}>🟡 處理中 (Processing)</option>
                        <option value="completed" {{ $repairRequest->status === 'completed' ? 'selected' : '' }}>🟢 已完修 (Completed)</option>
                        <option value="rejected" {{ $repairRequest->status === 'rejected' ? 'selected' : '' }}>⚫ 退回 / 不處理 (Rejected)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">總部 / 維修人員備註</label>
                    <textarea class="form-control @error('admin_note') is-invalid @enderror" name="admin_note" rows="6" placeholder="例如：已聯絡水電師傅，預計週五下午前往檢修...">{{ old('admin_note', $repairRequest->admin_note) }}</textarea>
                    <small class="form-hint mt-2"><i class="ti ti-info-circle"></i> 此備註將顯示給該店家的管理員查看，以利雙方同步維修進度。</small>
                    @error('admin_note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="ti ti-device-floppy me-2"></i> 儲存處理進度
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
