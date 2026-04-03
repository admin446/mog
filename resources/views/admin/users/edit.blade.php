@extends('layouts.app')

@section('title', '編輯會員資料 - Music Of Station')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <div class="mb-1">
            <ol class="breadcrumb" aria-label="breadcrumbs">
                <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">會員列表</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">編輯會員資料</a></li>
            </ol>
        </div>
        <h2 class="page-title">
            編輯會員：{{ $user->name }}
            @if(!$user->is_active)
                <span class="badge bg-danger ms-2">已停權</span>
            @endif
        </h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.users.index') }}" class="btn btn-link text-secondary">
            <i class="ti ti-arrow-left me-2"></i> 返回列表
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    <div class="col-lg-8">
        <form class="card" action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-user-edit text-primary me-2"></i> 會員基本與詳細資料</h3>
            </div>

            <div class="card-body">
                <div class="row align-items-center mb-4 pb-3 border-bottom">
                    <div class="col-auto">
                        <span class="avatar avatar-xl rounded-circle" style="background-image: url('{{ $user->avatar_path ? asset('storage/'.$user->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}')"></span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium fs-3">{{ $user->name }}</div>
                        <div class="text-secondary mb-1">ID: {{ $user->id }} | 註冊於 {{ $user->created_at->format('Y-m-d H:i') }}</div>
                        <div>
                            @if($user->email_verified_at)
                                <span class="badge bg-green-lt"><i class="ti ti-check me-1"></i>信箱已驗證</span>
                            @else
                                <span class="badge bg-yellow-lt"><i class="ti ti-alert-circle me-1"></i>信箱未驗證</span>
                            @endif

                            @if($user->phone_verified_at)
                                <span class="badge bg-green-lt"><i class="ti ti-check me-1"></i>手機已驗證</span>
                            @endif

                            @if($user->two_factor_secret)
                                <span class="badge bg-purple-lt"><i class="ti ti-shield-lock me-1"></i>已啟用 2FA</span>
                            @endif
                        </div>
                    </div>
                </div>

                <h4 class="mb-3">核心帳號設定</h4>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label required">顯示名稱 (暱稱)</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">登入電子郵件</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">強制變更密碼</label>
                        <input type="text" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="若不修改請留空">
                        <small class="form-hint">直接輸入明碼，系統將自動加密儲存。</small>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">行動電話</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="09xxxxxxxx" maxlength="10">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h4 class="mb-3 border-top pt-3">實體與聯絡資訊</h4>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">真實姓名</label>
                        <input type="text" class="form-control" name="real_name" value="{{ old('real_name', $user->real_name) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">性別</label>
                        <select class="form-select" name="gender">
                            <option value="">未設定</option>
                            <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>生理男</option>
                            <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>生理女</option>
                            <option value="other" {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>其他</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">出生年月日</label>
                        <input type="date" class="form-control" name="birthday" value="{{ old('birthday', $user->birthday?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">郵遞區號</label>
                        <input type="text" class="form-control" name="zip_code" value="{{ old('zip_code', $user->zip_code) }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">聯絡地址</label>
                        <input type="text" class="form-control" name="address" value="{{ old('address', $user->address) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">就讀學校 / 職業</label>
                        <input type="text" class="form-control" name="school" value="{{ old('school', $user->school) }}">
                    </div>
                </div>

                <h4 class="mb-3 border-top pt-3">社群連結綁定</h4>
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-brand-discord"></i></span>
                            <input type="text" class="form-control" name="social_links[discord]" value="{{ old('social_links.discord', $user->social_links['discord'] ?? '') }}" placeholder="Discord ID">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-brand-instagram"></i></span>
                            <input type="text" class="form-control" name="social_links[instagram]" value="{{ old('social_links.instagram', $user->social_links['instagram'] ?? '') }}" placeholder="IG 帳號">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-brand-facebook"></i></span>
                            <input type="text" class="form-control" name="social_links[facebook]" value="{{ old('social_links.facebook', $user->social_links['facebook'] ?? '') }}" placeholder="Facebook 網址">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-world-www"></i></span>
                            <input type="text" class="form-control" name="social_links[world]" value="{{ old('social_links.world', $user->social_links['world'] ?? '') }}" placeholder="個人網站">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-2"></i> 儲存會員資料
                </button>
            </div>
        </form>
    </div>

    <div class="col-lg-4">

        <form class="card mb-3" action="{{ route('admin.users.roles.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-header bg-primary-lt">
                <h3 class="card-title"><i class="ti ti-shield-lock text-primary me-2"></i> 權限與角色指派</h3>
            </div>
            <div class="card-body">
                <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                    @foreach($roles as $role)
                    <label class="form-selectgroup-item flex-fill mb-2">
                        <input type="checkbox" name="roles[]" value="{{ $role->name }}" class="form-selectgroup-input" {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                        <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                                <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                                <span class="font-weight-medium mb-1 d-block">{{ $role->name }}</span>
                                <div class="text-secondary text-sm">
                                    @if($role->name === 'Super Admin')
                                        擁有系統最高權限。
                                    @else
                                        權限：{{ $role->permissions->pluck('name')->implode(', ') ?: '無' }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">儲存角色</button>
            </div>
        </form>

        <div class="card">
            <div class="card-header {{ $user->is_active ? 'bg-danger-lt' : 'bg-success-lt' }}">
                <h3 class="card-title">
                    <i class="ti ti-settings me-2 {{ $user->is_active ? 'text-danger' : 'text-success' }}"></i>
                    帳號狀態管理
                </h3>
            </div>
            <div class="card-body text-center py-4">
                <div class="mb-3">
                    目前狀態：
                    @if($user->is_active)
                        <span class="badge bg-green text-green-fg fs-5">正常啟用中</span>
                    @else
                        <span class="badge bg-danger text-danger-fg fs-5">已被停權鎖定</span>
                    @endif
                </div>

                <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" id="status-form">
                    @csrf
                    @if($user->is_active)
                        <p class="text-secondary text-sm">停權後，該會員將無法登入系統與進行任何操作。</p>
                        <button type="button" class="btn btn-danger w-100 btn-toggle-status" data-action="suspend">
                            <i class="ti ti-user-x me-2"></i> 強制停權此帳號
                        </button>
                    @else
                        <p class="text-secondary text-sm">解鎖後，該會員將恢復正常登入與操作權限。</p>
                        <button type="button" class="btn btn-success w-100 btn-toggle-status" data-action="activate">
                            <i class="ti ti-user-check me-2"></i> 解除停權並啟用
                        </button>
                    @endif
                </form>
            </div>
        </div>

    </div>
</div>
<script type="module">
    document.querySelectorAll('.btn-toggle-status').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('status-form');
            const action = this.getAttribute('data-action');

            let swalConfig = {};

            // 根據不同的動作設定不同的提示框樣式
            if (action === 'suspend') {
                swalConfig = {
                    title: '確定要停權此會員嗎？',
                    text: "停權後，該會員將被強制登出，且無法再登入系統！",
                    icon: 'warning',
                    confirmButtonText: '是的，強制停權',
                    confirmButtonColor: '#d33', // 紅色
                };
            } else {
                swalConfig = {
                    title: '確定要解除停權嗎？',
                    text: "解除後，該會員將恢復所有登入與操作權限。",
                    icon: 'question',
                    confirmButtonText: '是的，恢復權限',
                    confirmButtonColor: '#2fb344', // 綠色
                };
            }

            // 呼叫 SweetAlert2
            Swal.fire({
                ...swalConfig,
                showCancelButton: true,
                cancelButtonColor: '#6e7582',
                cancelButtonText: '取消',
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
