@extends('authkit::layouts.auth')
@section('page_title', 'تأیید رمز عبور')
@authkitVite(['resources/vendor/authkit/js/auth/confirm-password.js'])


@section('content')
    <div class="position-absolute top-50 start-50 translate-middle w-100">
        <form id="confirm-password-form" action="{{ route('password.confirm.verify') }}" method="POST" novalidate class="w-100">
            @csrf

            <h1 class="fs-20 fw-bold text-body">تأیید رمز عبور</h1>
            <p class="fw-light text-body-secondary fs-14 fs-md-500 text-start mb-35">برای ادامه، لطفاً رمز عبور حساب کاربری خود را جهت تأیید هویت وارد نمایید.</p>

            <div class="position-relative">
                <label class="form-group rounded-3 fw-light p-14 @error('password') is-invalid @enderror d-flex align-items-center justify-content-between gap-2">
                    <input type="password" name="password" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " required dir="ltr" autocomplete="current-password" autofocus>
                    <span class="form-label text-body-secondary fw-light fs-13">گذرواژه</span>
                    <x-authkit::icons.lock-icon color="var(--bs-secondary-color)" />
                </label>
            </div>
            <span id="password_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>

            <button type="submit" class="submit-btn mt-20 rounded-3 fw-medium fs-14">تأیید و ادامه</button>
        </form>

        <form id="password-reset-link-form" action="{{ route('password.send-reset-link') }}" method="POST" class="mt-20 text-center">
            @csrf
            <span class="text-body-secondary fw-medium fs-13">رمز عبور خود را فراموش کرده‌اید؟</span>
            <button type="submit" class="btn btn-link p-0 ms-1 fs-13 fw-medium text-body">بازیابی رمز عبور</button>
        </form>
    </div>
@endsection
