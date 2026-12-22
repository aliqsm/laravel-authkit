<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('page_title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @authkitVite(['resources/vendor/authkit/css/app.css', 'resources/vendor/authkit/js/app.js'])
    @include('authkit::components.font')

    <!-- جلوگیری از پرش تم -->
    <script>
        const htmlEl = document.documentElement;
        const currentTheme = localStorage.getItem('authkit-theme') || 'light';
        htmlEl.dataset.bsTheme = currentTheme;
    </script>
</head>

<body>
    <div class="container-fluid px-0 px-md-2">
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
        <div class="authkit-auth-layout container px-16 py-30 position-relative">
            @yield('content')
        </div>
    </div>
</body>

</html>
