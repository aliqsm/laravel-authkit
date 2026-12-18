@extends('authkit::layouts.auth')
@section('page_title', 'بازنشانی رمز عبور')
@authkitVite(['resources/vendor/authkit/js/auth/reset-password.js'])



@section('content')
    <form id="reset-password-form" action="{{ route('password.update') }}" method="POST" novalidate class="w-100 position-absolute top-50 start-50 translate-middle">
        @csrf

        <h1 class="fs-20 fw-bold text-body">بازنشانی رمز عبور</h1>
        <p class="fw-light text-body-secondary fs-14 fs-md-500 text-start mb-35">لطفاً رمز عبور جدید خود را وارد کرده و تأیید کنید.</p>

        <input type="hidden" name="email" value="{{ $email }}">
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="position-relative">
            <label class="form-group rounded-3 fw-light p-14 d-flex align-items-center justify-content-between gap-2">
                <input type="password" name="password" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " dir="ltr" required autocomplete="off" autofocus>
                <span class="form-label text-body-secondary fw-light fs-13">گذرواژه</span>
                <x-authkit::icons.lock-icon color="var(--bs-secondary-color)" />
            </label>
        </div>
        <span id="password_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>

        <div class="position-relative mt-16 mt-md-400">
            <label class="form-group rounded-3 fw-light p-14 d-flex align-items-center justify-content-between gap-2">
                <input type="password" name="password_confirmation" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " dir="ltr" required autocomplete="off">
                <span class="form-label text-body-secondary fw-light fs-13">تکرار گذرواژه</span>
                <x-authkit::icons.lock-icon color="var(--bs-secondary-color)" />
            </label>
        </div>
        <span id="password_confirmation_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>

        <button type="submit" class="submit-btn mt-30 rounded-3 fw-medium fs-14">ذخیره رمز عبور جدید</button>
        <a href="{{ route('dashboard') }}" class="d-block text-body-secondary text-decoration-none mt-16 text-center fw-medium fs-13">انصراف</a>
    </form>
@endsection
