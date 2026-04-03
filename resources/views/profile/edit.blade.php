@extends('layouts.app')

@section('title', '個人資料 - Music Of Station')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <h2 class="page-title">個人資料與安全設定</h2>
            <div class="text-secondary mt-1">管理您的聯絡資訊、密碼與二因素認證。</div>
        </div>
    </div>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-user-circle me-2 text-primary"></i> 基本帳號設定</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-4 align-items-center mb-4">
                            <div class="col-auto">
                                @if ($user->avatar_path)
                                    <span class="avatar avatar-xl rounded"
                                        style="background-image: url('{{ asset('storage/' . $user->avatar_path) }}')"></span>
                                @else
                                    <span class="avatar avatar-xl rounded bg-blue-lt">
                                        <i class="ti ti-user fs-1"></i>
                                    </span>
                                @endif
                            </div>
                            <div class="col">
                                <label class="form-label">上傳新頭像</label>
                                <input type="file" name="avatar"
                                    class="form-control @error('avatar') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png,.webp,.heic">
                                <small class="form-hint">支援 JPG, PNG, WebP 與 HEIC，最大 5MB。系統將自動轉為 WebP 格式。</small>
                                @error('avatar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label required">顯示名稱 (暱稱)</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label required mb-0">登入電子郵件</label>
                                    @if ($user->email_verified_at)
                                        <span class="badge bg-green-lt"><i class="ti ti-check me-1"></i>已驗證</span>
                                    @else
                                        <span class="badge bg-yellow-lt"><i class="ti ti-alert-circle me-1"></i>未驗證</span>
                                    @endif
                                </div>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email', $user->email) }}" required>
                                @if (!$user->email_verified_at)
                                    <div class="mt-2 text-end">
                                        <a href="#" class="text-sm text-decoration-none"><i
                                                class="ti ti-mail-forward me-1"></i>重新發送驗證信</a>
                                    </div>
                                @endif
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-id-badge me-2 text-primary"></i> 詳細個人輪廓</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">真實姓名</label>
                                <div class="input-icon">
                                    <span class="input-icon-addon"><i class="ti ti-id"></i></span>
                                    <input type="text" class="form-control" name="real_name"
                                        value="{{ old('real_name', $user->real_name) }}" placeholder="請輸入您的真實姓名">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label mb-0">行動電話</label>
                                    @if ($user->phone_verified_at)
                                        <span class="badge bg-green-lt"><i class="ti ti-check me-1"></i>已驗證</span>
                                    @else
                                        <span class="badge bg-yellow-lt"><i class="ti ti-alert-circle me-1"></i>未驗證</span>
                                    @endif
                                </div>
                                <div class="input-icon">
                                    <span class="input-icon-addon"><i class="ti ti-device-mobile"></i></span>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        name="phone" value="{{ old('phone', $user->phone) }}" placeholder="例如：0912345678"
                                        maxlength="10" pattern="09\d{8}">
                                </div>

                                @if (!$user->phone_verified_at && $user->phone)
                                    <div class="mt-2 text-end">
                                        <a href="#" class="text-sm text-decoration-none text-primary"><i
                                                class="ti ti-message-2 me-1"></i>發送驗證簡訊</a>
                                    </div>
                                @endif
                                @error('phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">性別</label>
                                <select class="form-select" name="gender">
                                    <option value="" selected>請選擇...</option>
                                    <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>
                                        生理男</option>
                                    <option value="female"
                                        {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>生理女</option>
                                    <option value="other"
                                        {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>其他 / 不願透露</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">出生年月日</label>
                                <input type="date" class="form-control" name="birthday"
                                    value="{{ old('birthday', $user->birthday?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">郵遞區號</label>
                                <input type="text" class="form-control" name="zip_code"
                                    value="{{ old('zip_code', $user->zip_code) }}">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">聯絡地址</label>
                                <input type="text" class="form-control" name="address"
                                    value="{{ old('address', $user->address) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">就讀學校 / 職業</label>
                                <input type="text" class="form-control" name="school"
                                    value="{{ old('school', $user->school) }}">
                            </div>

                            <div class="col-12 border-top pt-3 mt-3">
                                <label class="form-label">社群連結綁定</label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ti ti-brand-discord"></i></span>
                                            <input type="text" class="form-control" name="social_links[discord]"
                                                value="{{ old('social_links.discord', $user->social_links['discord'] ?? '') }}"
                                                placeholder="Discord ID">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ti ti-brand-instagram"></i></span>
                                            <input type="text" class="form-control" name="social_links[instagram]"
                                                value="{{ old('social_links.instagram', $user->social_links['instagram'] ?? '') }}"
                                                placeholder="IG 帳號">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ti ti-brand-facebook"></i></span>
                                            <input type="text" class="form-control" name="social_links[facebook]"
                                                value="{{ old('social_links.facebook', $user->social_links['facebook'] ?? '') }}"
                                                placeholder="Facebook 個人頁面網址">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ti ti-world-www"></i></span>
                                            <input type="text" class="form-control" name="social_links[world]"
                                                value="{{ old('social_links.world', $user->social_links['world'] ?? '') }}"
                                                placeholder="Website 個人網站網址">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header border-top">
                        <h3 class="card-title"><i class="ti ti-lock me-2 text-primary"></i> 變更密碼</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary mb-3">若不需變更密碼，請留空即可。</p>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">新密碼</label>
                                <div class="input-group input-group-flat">
                                    <span class="input-group-text"><i class="ti ti-key"></i></span>
                                    <input type="password" id="profile-password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        placeholder="請輸入新密碼">
                                    <span class="input-group-text">
                                        <a href="#" class="link-secondary" title="顯示密碼" data-bs-toggle="tooltip"
                                            onclick="event.preventDefault(); togglePassword('profile-password', this)">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                    </span>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">確認新密碼</label>
                                <div class="input-group input-group-flat">
                                    <span class="input-group-text"><i class="ti ti-shield-check"></i></span>
                                    <input type="password" id="profile-password-confirm" class="form-control"
                                        name="password_confirmation" placeholder="再次輸入新密碼">
                                    <span class="input-group-text">
                                        <a href="#" class="link-secondary" title="顯示密碼" data-bs-toggle="tooltip"
                                            onclick="event.preventDefault(); togglePassword('profile-password-confirm', this)">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end bg-transparent">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="ti ti-device-floppy me-2"></i> 儲存所有資料變更
                        </button>
                    </div>
                </div>
            </form>

            <div class="card mb-4">
                <div class="card-header bg-primary-lt">
                    <h3 class="card-title"><i class="ti ti-shield-lock me-2 text-primary"></i> 二因素認證 (2FA)</h3>
                </div>
                <div class="card-body">
                    @if ($user->two_factor_secret)
                        <div class="alert alert-important alert-success shadow-sm mb-3">
                            <div class="d-flex">
                                <i class="ti ti-check me-2 fs-2"></i>
                                <div>
                                    <h4 class="mb-1">2FA 已成功啟用</h4>
                                    <div class="text-secondary">您的帳號目前受到雙重驗證保護。</div>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('profile.2fa.disable') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('確定要停用二因素認證嗎？這將會降低帳號安全性。')">
                                <i class="ti ti-lock-off me-2"></i> 停用 2FA 驗證
                            </button>
                        </form>
                    @else
                        <div class="row align-items-center">

                            <div class="col-12 col-md-auto text-center mb-4 mb-md-0 pe-md-4 border-end-md">
                                <div class="bg-white p-2 rounded border d-inline-block shadow-sm">
                                    {!! $qrCodeSvg !!}
                                </div>
                            </div>

                            <div class="col-12 col-md">
                                <h4 class="mb-2">加強帳號安全</h4>
                                <p class="text-secondary mb-3 text-sm">
                                    請使用手機上的
                                    <strong>Microsoft Authenticator</strong>、
                                    <strong>Google Authenticator</strong> 或
                                    <strong>Authy</strong> 掃描左側 QR Code。
                                </p>

                                <div class="mb-3">
                                    <span class="text-muted small d-block mb-1">手動輸入金鑰 (若無法掃描)：</span>
                                    <div
                                        class="font-monospace text-primary bg-light p-2 rounded user-select-all fw-bold d-inline-block">
                                        {{ $secret }}
                                    </div>
                                </div>

                                <form action="{{ route('profile.2fa.enable') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="secret" value="{{ $secret }}">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-12 col-sm-auto">
                                            <input type="text" name="otp"
                                                class="form-control text-center fs-3 letter-spacing-2"
                                                placeholder="輸入 6 位數" maxlength="6" required autocomplete="off"
                                                style="width: 160px;">
                                        </div>
                                        <div class="col-12 col-sm-auto">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="ti ti-circle-check me-2"></i> 驗證並啟用 2FA
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
