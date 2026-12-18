@extends('authkit::layouts.auth')
@section('page_title', 'ورود')
@authkitVite(['resources/vendor/authkit/js/auth/login.js'])


@section('content')
    <div class="position-absolute top-50 start-50 translate-middle w-100">

        <h1 class="fs-20 fw-bold text-body">ورود به حساب کاربری</h1>
        <p class="fw-light text-body-secondary fs-14 fs-md-500 text-start mb-35">برای ادامه، اطلاعات حساب خود را وارد کنید.</p>


        <form id="login-form" action="{{ route('login') }}" method="POST" novalidate class="w-100">
            @csrf

            <div class="position-relative">
                <label class="form-group rounded-3 fw-light p-14 d-flex align-items-center justify-content-between gap-2">
                    <input type="email" name="email" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " value="" dir="ltr" required autocomplete="off" autofocus>
                    <span class="form-label text-body-secondary fw-light fs-13">نام کاربری</span>
                    <x-authkit::icons.user-icon3 color="var(--bs-secondary-color)" />
                </label>
            </div>
            <span id="email_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>

            <div class="position-relative mt-16 mt-md-400">
                <label class="form-group rounded-3 fw-light p-14 d-flex align-items-center justify-content-between gap-2">
                    <input type="password" name="password" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " value="" dir="ltr" required autocomplete="off">
                    <span class="form-label text-body-secondary fw-light fs-13">گذرواژه</span>
                    <x-authkit::icons.lock-icon color="var(--bs-secondary-color)" />
                </label>
            </div>
            <span id="password_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>

            <div class="d-flex align-items-center justify-content-between mt-16">
                <label class="form-check-label text-body-secondary fw-medium fs-13 d-flex align-items-center justify-content-start gap-1">
                    <input type="checkbox" name="remember" value="1" style="width: 1rem; height: 1rem;accent-color: var(--bs-body-color);">
                    مرا بخاطر بسپار
                </label>
                @if (config('authkit.features.password_reset', true))
                    <a href="{{ route('password.request') }}" class="fw-medium text-body-secondary fs-13">فراموشی رمز عبور؟</a>
                @endif
            </div>

            <button type="submit" class="submit-btn mt-30 rounded-3 fw-medium fs-14">ورود به حساب</button>
        </form>


        @if (config('authkit.features.google_login', true))
            <div class="d-flex align-items-center gap-2 mt-16">
                <hr class="flex-grow-1 my-0">
                <span class="text-body-secondary fs-13">یا</span>
                <hr class="flex-grow-1 my-0">
            </div>

            <a href="{{ route('oauth.google.redirect') }}" class="btn bg-body-secondary border w-100 mt-16 py-14 rounded-3 fw-medium fs-14 d-flex align-items-center justify-content-center gap-2">
                <x-authkit::icons.google-icon :width="20" :height="20" />
                ورود با گوگل
            </a>
        @endif

        @if (config('authkit.features.registration', true))
            <p class="mb-0 mt-20 text-center text-body-secondary fw-medium fs-13">حساب کاربری ندارید؟
                <a href="{{ route('register') }}" class="text-body fs-13">ساخت حساب</a>
            </p>
        @endif
    </div>
@endsection
