@extends('layouts.app')

@section('title', '編輯角色 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">群組與權限管理</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">編輯角色</a></li>
            </ol>
        </div>
        <h2 class="page-title">編輯角色：{{ $role->name }}</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-link text-secondary">
            <i class="ti ti-arrow-left me-2"></i> 返回列表
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <form class="card" action="{{ route('admin.roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="form-label required">角色名稱</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name', $role->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">分配操作權限</label>
                    <div class="row g-2">
                        @foreach($permissions as $permission)
                            <div class="col-sm-6 col-md-4">
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="form-selectgroup-input" {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <div class="form-selectgroup-label d-flex align-items-center p-3">
                                        <div class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </div>
                                        <div>
                                            <span class="font-weight-medium mb-1 d-block">{{ $permission->name }}</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-link link-secondary me-2">取消</a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-2"></i> 儲存變更
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
