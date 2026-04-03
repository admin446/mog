@extends('layouts.app')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">編輯設備群組：{{ $group->name }}</h2>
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
            <form action="{{ route('admin.signage.groups.update', $group) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">群組名稱</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $group->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label required">綁定畫布版型</label>
                            <select class="form-select @error('layout_id') is-invalid @enderror" name="layout_id" required>
                                @foreach($layouts as $layout)
                                    <option value="{{ $layout->id }}" @selected(old('layout_id', $group->layout_id) == $layout->id)>{{ $layout->name }} ({{ $layout->resolution }})</option>
                                @endforeach
                            </select>
                            @error('layout_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">所屬門店 (若為跨店全域群組請留空)</label>
                            <select class="form-select @error('store_id') is-invalid @enderror" name="store_id">
                                <option value="">-- 無 (跨店全域群組) --</option>
                                @foreach($stores as $store)
                                    <option value="{{ $store->id }}" @selected(old('store_id', $group->store_id) == $store->id)>{{ $store->name }}</option>
                                @endforeach
                            </select>
                            @error('store_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">群組描述</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="3">{{ old('description', $group->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">儲存變更</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
