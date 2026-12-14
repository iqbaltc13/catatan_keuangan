@php
    $inTrx  = request()->routeIs('transaksi*');
    $inLap  = request()->routeIs('laporan.*');
    $inTg   = request()->routeIs('telegram-messages.*');
    $inSet  = request()->routeIs('account*', 'category*', 'users*');
    $inDash = !($inTrx || $inLap || $inTg || $inSet);
    $act = fn (bool $on) => $on ? 'active' : '';
@endphp
<!-- Left Sidebar (two-column, Ubold saas) -->
<div class="left-side-menu">
    <div class="h-100">
        <div class="sidebar-content">
            <div class="sidebar-icon-menu h-100" data-simplebar>
                <a href="{{ route('dashboard') }}" class="logo">
                    <span><img src="{{ asset('ubold/assets/images/logo-sm-light.png') }}" alt="" height="28"></span>
                </a>
                <nav class="nav flex-column" id="two-col-sidenav-main">
                    <a class="nav-link {{ $act($inDash) }}" href="#dashboard" title="Dashboard"><i data-feather="home"></i></a>
                    <a class="nav-link {{ $act($inTrx) }}" href="#transaksi" title="Transaksi"><i data-feather="credit-card"></i></a>
                    <a class="nav-link {{ $act($inLap) }}" href="#laporan" title="Laporan"><i data-feather="bar-chart-2"></i></a>
                    <a class="nav-link {{ $act($inTg) }}" href="#telegram" title="Telegram"><i data-feather="send"></i></a>
                    <a class="nav-link {{ $act($inSet) }}" href="#pengaturan" title="Pengaturan"><i data-feather="settings"></i></a>
                </nav>
            </div>

            <div class="sidebar-main-menu">
                <div id="two-col-menu" class="h-100" data-simplebar>

                    <div class="twocolumn-menu-item {{ $inDash ? 'd-block' : '' }}" id="dashboard">
                        <div class="title-box">
                            <h5 class="menu-title">Dashboard</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('dashboard')) }}" href="{{ route('dashboard') }}">Ringkasan</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="twocolumn-menu-item {{ $inTrx ? 'd-block' : '' }}" id="transaksi">
                        <div class="title-box">
                            <h5 class="menu-title">Transaksi</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('transaksi', 'transaksi.edit')) }}" href="{{ route('transaksi') }}">Daftar Transaksi</a></li>
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('transaksi.create')) }}" href="{{ route('transaksi.create') }}">Tambah Transaksi</a></li>
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('transaksi.import')) }}" href="{{ route('transaksi.import') }}">Import Excel</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="twocolumn-menu-item {{ $inLap ? 'd-block' : '' }}" id="laporan">
                        <div class="title-box">
                            <h5 class="menu-title">Laporan</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('laporan.harian')) }}" href="{{ route('laporan.harian') }}">Harian</a></li>
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('laporan.bulanan')) }}" href="{{ route('laporan.bulanan') }}">Bulanan</a></li>
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('laporan.tahunan')) }}" href="{{ route('laporan.tahunan') }}">Tahunan</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="twocolumn-menu-item {{ $inTg ? 'd-block' : '' }}" id="telegram">
                        <div class="title-box">
                            <h5 class="menu-title">Telegram</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item"><a class="nav-link {{ $act($inTg) }}" href="{{ route('telegram-messages.index') }}">Chat Mentah</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="twocolumn-menu-item {{ $inSet ? 'd-block' : '' }}" id="pengaturan">
                        <div class="title-box">
                            <h5 class="menu-title">Pengaturan</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('account*')) }}" href="{{ route('account') }}">Penyimpanan / Akun</a></li>
                                <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('category*')) }}" href="{{ route('category') }}">Kategori</a></li>
                                @if (auth()->user()->isAdmin())
                                    <li class="nav-item"><a class="nav-link {{ $act(request()->routeIs('users*')) }}" href="{{ route('users') }}">Manajemen User</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
<!-- Left Sidebar End -->
