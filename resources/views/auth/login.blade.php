@extends('layouts.auth')

@section('title', '登入 - Music Of Game')

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">登入您的帳號</h2>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-title">登入失敗</h4>
                <div class="text-secondary">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" autocomplete="off" novalidate>
            @csrf

            <div class="mb-3">
                <label class="form-label">電子郵件</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="your@email.com" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-2">
                <label class="form-label">
                    密碼
                    <span class="form-label-description">
                        <a href="#">忘記密碼？</a>
                    </span>
                </label>
                <div class="input-group input-group-flat">
                    <input type="password" id="login-password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="您的密碼" required>
                    <span class="input-group-text">
                        <a href="#" class="link-secondary" title="顯示密碼" data-bs-toggle="tooltip" onclick="event.preventDefault(); togglePassword('login-password', this)">
                            <i class="ti ti-eye"></i>
                        </a>
                    </span>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-2">
                <label class="form-check">
                    <input type="checkbox" class="form-check-input" name="remember"/>
                    <span class="form-check-label">記住我 (Remember me)</span>
                </label>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">登入 (Sign in)</button>
            </div>
        </form>
    </div>

    <div class="hr-text">or</div>
    <div class="card-body">
        <div class="row">
            <div class="col">
                <a href="#" class="btn w-100">
                    <i class="ti ti-brand-discord text-discord me-2"></i>
                    Discord
                </a>
            </div>
            <div class="col">
                <a href="#" class="btn w-100">
                    <i class="ti ti-brand-google text-google me-2"></i>
                    Google
                </a>
            </div>
        </div>
    </div>
</div>
<div class="text-center text-secondary mt-3">
    還沒有帳號嗎？ <a href="{{ route('register') }}" tabindex="-1">註冊新帳號</a>
</div>
@endsection
