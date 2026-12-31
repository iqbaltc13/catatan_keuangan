<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Dashboard') | Keuangan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('ubold/assets/images/favicon.ico') }}">
    @include('partials.head-css')
    <style>
        .table-striped { --bs-table-striped-bg: #eef3f8; }                        /* warna baris selang-seling */
        [data-bs-theme="dark"] .table-striped { --bs-table-striped-bg: #2a3340; } /* mode gelap */
    </style>
    @stack('styles')
</head>

<body class="loading" data-layout-mode="two-column" data-layout='{"mode": "light", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "light", "size": "default", "showuser": false}, "topbar": {"color": "light"}, "showRightSidebarOnPageLoad": false}'>

    <div id="wrapper">

        @include('partials.topbar')
        @include('partials.sidebar')

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    @yield('actions')
                                </div>
                                <h4 class="page-title">@yield('page-title', 'Dashboard')</h4>
                            </div>
                        </div>
                    </div>

                    @include('partials.flash')
                    @yield('content')

                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 text-md-end">{{ date('Y') }} &copy; Pencatatan Keuangan</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('ubold/assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('ubold/assets/js/app.min.js') }}"></script>
    @include('partials.ajax-table')
    @stack('scripts')
</body>
</html>
