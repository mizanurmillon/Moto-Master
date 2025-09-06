<!-- Begin page -->
<div id="layout-wrapper">

    <header id="page-topbar" class="bg-white shadow-sm">
        <div class="navbar-header d-flex justify-content-between align-items-center px-3">
            <!-- Left Section -->
            <div class="d-flex align-items-center">
                <!-- LOGO -->
                <div class="navbar-brand-box d-flex align-items-center">
                    <a href="{{ route('admin.dashboard') }}" class="logo logo-light d-flex align-items-center">
                        <span class="logo-sm me-2">
                            <img src="{{ asset($systemSetting->favicon ?? 'backend/assets/images/logo-minimize.svg') }}"
                                alt="Favicon" class="img-fluid" style="max-height: 40px;">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ asset($systemSetting->logo ?? 'backend/assets/images/logo-default.svg') }}"
                                alt="Logo" class="img-fluid" style="max-height: 60px;">
                        </span>
                    </a>
                </div>

                <!-- Toggle Button -->
                <button type="button" class="btn btn-sm ms-3" id="vertical-menu-btn">
                    <i class="fa fa-fw fa-bars"></i>
                </button>
            </div>

            <!-- Right Section -->
            <div class="d-flex align-items-center">
                <!-- Fullscreen -->
                <div class="dropdown d-none d-lg-inline-block me-2">
                    <button type="button" class="btn btn-sm" data-bs-toggle="fullscreen">
                        <i class="bx bx-fullscreen"></i>
                    </button>
                </div>

                <!-- User Dropdown -->
                <div class="dropdown">
                    <button type="button" class="btn d-flex align-items-center"
                        id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <img class="rounded-circle me-2"
                            src="{{ asset(Auth::user()->avatar ?? 'backend/assets/images/profile.jpeg') }}"
                            alt="User Avatar" style="width:35px; height:35px; object-fit:cover;">
                        <span class="d-none d-xl-inline-block fw-semibold text-dark">
                            {{ auth()->user()->name }}
                        </span>
                        <i class="mdi mdi-chevron-down d-none d-xl-inline-block ms-1"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="{{ route('profile.setting') }}">
                            <i class="bx bx-user me-2"></i> Profile
                        </a>
                        <a class="dropdown-item" href="{{ route('system.index') }}">
                            <i class="bx bx-cog me-2"></i> Setting
                        </a>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                            <i class="bx bx-power-off me-2 text-danger"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

</div>
