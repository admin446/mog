@extends('layouts.auth')

@section('title', '註冊帳號 - Music Of Game')

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">建立新帳號</h2>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-title">請修正以下錯誤：</h4>
                <div class="text-secondary">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" autocomplete="off" novalidate>
            @csrf

            <div class="mb-3">
                <label class="form-label">顯示名稱 (Name)</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="輸入您的稱呼" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">電子郵件 (Email)</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="your@email.com" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">密碼 (Password)</label>
                <div class="input-group input-group-flat">
                    <input type="password" id="reg-password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="最少 8 個字元" required>
                    <span class="input-group-text">
                        <a href="#" class="link-secondary" tabindex="-1" title="顯示密碼" onclick="event.preventDefault(); togglePassword('reg-password', this)">
                            <i class="ti ti-eye"></i>
                        </a>
                    </span>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">確認密碼 (Confirm Password)</label>
                <div class="input-group input-group-flat">
                    <input type="password" id="reg-password-confirm" name="password_confirmation" class="form-control" placeholder="再次輸入密碼" required>
                    <span class="input-group-text">
                        <a href="#" class="link-secondary" tabindex="-1" title="顯示密碼" onclick="event.preventDefault(); togglePassword('reg-password-confirm', this)">
                            <i class="ti ti-eye"></i>
                        </a>
                    </span>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">註冊 (Register)</button>
            </div>
        </form>
    </div>
</div>
<div class="text-center text-secondary mt-3">
    已經有帳號了嗎？ <a href="{{ route('login') }}" tabindex="-1">點此登入</a>
</div>
@endsection
