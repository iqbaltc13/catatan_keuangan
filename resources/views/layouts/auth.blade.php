<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Login') | Keuangan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('ubold/assets/images/favicon.ico') }}">
    @include('partials.head-css')
</head>

<body class="loading authentication-bg authentication-bg-pattern">
    <div class="account-pages mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('ubold/assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('ubold/assets/js/app.min.js') }}"></script>
</body>
</html>
