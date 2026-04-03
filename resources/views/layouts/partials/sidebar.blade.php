<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="/">
                <i class="ti ti-music text-primary me-2"></i>
                Music Of Game
            </a>
        </h1>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="/">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-home fs-2"></i>
                        </span>
                        <span class="nav-link-title">儀表板 (Dashboard)</span>
                    </a>
                </li>

                @can('檢視會員')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-user" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-users fs-2"></i>
                        </span>
                        <span class="nav-link-title">會員管理 (Users)</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                            <i class="ti ti-list me-2"></i> 會員列表
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.levels.index') }}">
                            <i class="ti ti-medal me-2"></i> 會員等級設定
                        </a>
                    </div>
                </li>
                @endcan

                @can('管理權限')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.roles.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-shield-lock fs-2"></i>
                        </span>
                        <span class="nav-link-title">權限管理 (Permissions)</span>
                    </a>
                </li>
                @endcan

                @can('管理點數')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-points" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-coin fs-2"></i>
                        </span>
                        <span class="nav-link-title">點數管理 (Points)</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">
                            <i class="ti ti-wallet me-2"></i> 線上儲值管理
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.serial-codes.index') }}">
                            <i class="ti ti-ticket me-2"></i> 序號產生與管理
                        </a>
                    </div>
                </li>
                @endcan

                @can('管理店家')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-stores" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-building-store fs-2"></i>
                        </span>
                        <span class="nav-link-title">店家資訊 (Stores)</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('admin.stores.index') }}">
                            <i class="ti ti-building me-2"></i> 店家資料管理
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.repairs.index') }}">
                            <i class="ti ti-tool me-2"></i> 報修維修管理
                        </a>
                    </div>
                </li>
                @endcan

                @can('管理看板')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-signage" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-device-tv fs-2"></i>
                        </span>
                        <span class="nav-link-title">數位看板 (Signage)</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('admin.signage.media.index') }}">
                            <i class="ti ti-photo me-2 text-muted"></i> 媒體庫管理
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.signage.layouts.index') }}">
                            <i class="ti ti-layout-board-split me-2 text-muted"></i> 畫布版型管理
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.signage.groups.index') }}">
                            <i class="ti ti-devices me-2 text-muted"></i> 設備群組管理
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.signage.devices.index') }}">
                            <i class="ti ti-plug-connected me-2 text-muted"></i> 實體設備配對
                        </a>
                    </div>
                </li>
                @endcan

                <li class="nav-item mt-auto pt-3">
                    <div class="nav-link text-muted fs-5 fw-bold text-uppercase pb-2">
                        個人專區 (My Center)
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.points.redeem') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-gift fs-2"></i>
                        </span>
                        <span class="nav-link-title">序號兌換</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.cards.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-clipboard-list fs-2"></i>
                        </span>
                        <span class="nav-link-title">我的卡片管理</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.repairs.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-clipboard-list fs-2"></i>
                        </span>
                        <span class="nav-link-title">我的報修紀錄</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profile.edit') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-user-cog fs-2"></i>
                        </span>
                        <span class="nav-link-title">帳號與安全設定</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</aside>
