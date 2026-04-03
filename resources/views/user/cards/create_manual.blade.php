@extends('layouts.app')

@section('title', '手動綁定 - Music Of Game')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">手動輸入 Access Code</h3></div>
            <div class="card-body">
                <form action="{{ route('user.cards.store_manual') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label required">20 位卡號 (Access Code)</label>
                        <input type="text" name="code" class="form-control form-control-lg fw-bold"
                               placeholder="0000 0000 0000 0000 0000" maxlength="20"
                               inputmode="numeric" style="font-size: 16px;" required>
                        <small class="form-hint">請輸入卡片背面印製的 20 位數字。</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">卡片名稱</label>
                        <input type="text" name="name" class="form-control" style="font-size: 16px;" placeholder="例如：我的主卡">
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">確認綁定</button>
                        <a href="{{ route('user.cards.index') }}" class="btn btn-link w-100 text-secondary">取消並返回</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
