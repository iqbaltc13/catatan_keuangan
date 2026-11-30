<!-- Topbar Start -->
<div class="navbar-custom">
    <div class="container-fluid">
        <ul class="list-unstyled topnav-menu float-end mb-0">
            <li class="dropdown notification-list topbar-dropdown">
                <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <img src="{{ asset('ubold/assets/images/users/user-9.jpg') }}" alt="user-image" class="rounded-circle">
                    <span class="pro-user-name ms-1">{{ auth()->user()->name }} <i class="mdi mdi-chevron-down"></i></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Halo, {{ auth()->user()->name }}</h6>
                    </div>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item notify-item">
                            <i class="fe-log-out"></i> <span>Logout</span>
                        </button>
                    </form>
                </div>
            </li>
        </ul>

        <!-- LOGO -->
        <div class="logo-box">
            <a href="{{ route('dashboard') }}" class="logo logo-dark text-center">
                <span class="logo-sm"><img src="{{ asset('ubold/assets/images/logo-sm.png') }}" alt="" height="22"></span>
                <span class="logo-lg"><img src="{{ asset('ubold/assets/images/logo-dark-2.png') }}" alt="" height="20"></span>
            </a>
            <a href="{{ route('dashboard') }}" class="logo logo-light text-center">
                <span class="logo-sm"><img src="{{ asset('ubold/assets/images/logo-sm.png') }}" alt="" height="22"></span>
                <span class="logo-lg"><img src="{{ asset('ubold/assets/images/logo-light-2.png') }}" alt="" height="20"></span>
            </a>
        </div>

        <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
            <li>
                <button class="button-menu-mobile waves-effect waves-light"><i class="fe-menu"></i></button>
            </li>
        </ul>
        <div class="clearfix"></div>
    </div>
</div>
<!-- end Topbar -->
