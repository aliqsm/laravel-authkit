<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ env('APP_NAME') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @authkitVite(['resources/vendor/authkit/css/app.css', 'resources/vendor/authkit/js/app.js', 'resources/vendor/authkit/js/auth/logout.js'])
    @include('authkit::components.font')

    <!-- جلوگیری از پرش تم -->
    <script>
        const htmlEl = document.documentElement;
        const currentTheme = localStorage.getItem('authkit-theme') || 'light';
        htmlEl.dataset.bsTheme = currentTheme;
    </script>
</head>

<body>
    <div class="container-fluid">
        <!-- ------------------------------------ -->
        <!-- theme icon -->
        <!-- ------------------------------------ -->
        <div class="position-relative">
            <button type="button" class="btn border-0 p-2 position-absolute" style="top: 15px;left:10px" onclick="changeAuthkitTheme()">
                <span id="moon-icon">
                    <x-icons.moon-icon :width="22" :height="22" color="currentColor" />
                </span>
                <span id="sun-icon">
                    <x-icons.sun-icon :width="22" :height="22" color="currentColor" />
                </span>
            </button>
        </div>

        <!-- ------------------------------------ -->
        <!-- Content -->
        <!-- ------------------------------------ -->
        <div class="authkit-dashboard-layout container px-1 py-3">
            <div class="mt-30 ms-1">
                @yield('haed')
            </div>
            <div class="mt-35">
                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>
