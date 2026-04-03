@extends('layouts.app')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">新增設備群組</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('admin.signage.groups.index') }}" class="btn btn-secondary">返回列表</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <form action="{{ route('admin.signage.groups.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">群組名稱</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="例如：直立式廣告機群組" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label required">綁定畫布版型</label>
                            <select class="form-select @error('layout_id') is-invalid @enderror" name="layout_id" required>
                                <option value="" disabled selected>請選擇版型...</option>
                                @foreach($layouts as $layout)
                                    <option value="{{ $layout->id }}" @selected(old('layout_id') == $layout->id)>{{ $layout->name }} ({{ $layout->resolution }})</option>
                                @endforeach
                            </select>
                            @error('layout_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">所屬門店 (若為跨店全域群組請留空)</label>
                            <select class="form-select @error('store_id') is-invalid @enderror" name="store_id">
                                <option value="">-- 無 (跨店全域群組) --</option>
                                @foreach($stores as $store)
                                    <option value="{{ $store->id }}" @selected(old('store_id') == $store->id)>{{ $store->name }}</option>
                                @endforeach
                            </select>
                            @error('store_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">群組描述</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="3" placeholder="選填，描述此群組的用途...">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">確認建立</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
