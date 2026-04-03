<header class="navbar navbar-expand-md d-none d-lg-flex d-print-none sticky-top">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-nav flex-row order-md-last">

            <div class="nav-item dropdown d-none d-md-flex me-3">
                <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="切換外觀">
                    <i class="ti ti-sun fs-2 theme-icon-light d-none"></i>
                    <i class="ti ti-moon fs-2 theme-icon-dark d-none"></i>
                    <i class="ti ti-device-desktop fs-2 theme-icon-auto d-none"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); setTheme('light')">
                        <i class="ti ti-sun me-2"></i> 淺色模式
                    </a>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); setTheme('dark')">
                        <i class="ti ti-moon me-2"></i> 深色模式
                    </a>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); setTheme('auto')">
                        <i class="ti ti-device-desktop me-2"></i> 自動 (跟隨系統)
                    </a>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                    <span class="avatar avatar-sm rounded-circle" style="background-image: url('{{ auth()->user()->avatar_path ? asset('storage/'.auth()->user()->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=random' }}')"></span>
                    <div class="d-none d-xl-block ps-2">
                        <div>{{ auth()->user()->name }}</div>
                        <div class="mt-1 small text-secondary">
                            {{ auth()->user()->roles->pluck('name')->first() ?? '一般會員' }}
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="ti ti-settings me-2"></i> 個人設定
                    </a>
                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="ti ti-logout me-2"></i> 登出系統
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="navbar-menu"></div>
    </div>
</header>

<script>
    function setTheme(theme) {
        localStorage.setItem('tablerTheme', theme);
        if (theme === 'auto') {
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-bs-theme', systemDark ? 'dark' : 'light');
        } else {
            document.documentElement.setAttribute('data-bs-theme', theme);
        }
        updateThemeIcon(theme);
    }

    function updateThemeIcon(theme) {
        document.querySelectorAll('.theme-icon-light, .theme-icon-dark, .theme-icon-auto').forEach(el => el.classList.add('d-none'));
        if (theme === 'light') document.querySelector('.theme-icon-light').classList.remove('d-none');
        else if (theme === 'dark') document.querySelector('.theme-icon-dark').classList.remove('d-none');
        else document.querySelector('.theme-icon-auto').classList.remove('d-none');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const currentTheme = localStorage.getItem('tablerTheme') || 'auto';
        updateThemeIcon(currentTheme);

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (localStorage.getItem('tablerTheme') === 'auto') {
                document.documentElement.setAttribute('data-bs-theme', e.matches ? 'dark' : 'light');
            }
        });
    });
</script>
