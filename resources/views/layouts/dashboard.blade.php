<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ env('APP_NAME') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @authkitVite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/auth/logout.js'])
    @include('authkit::components.font')
</head>

<body class="bg-light">

    <div class="container-fluid">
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
