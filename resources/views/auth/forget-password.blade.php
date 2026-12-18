@extends('authkit::layouts.auth')
@section('page_title', 'فراموشی رمز عبور')
@authkitVite(['resources/vendor/authkit/js/auth/forgot-password.js'])



@section('content')
    <form id="forgot-password-form" action="{{ route('password.email') }}" method="POST" novalidate class="w-100 position-absolute top-50 start-50 translate-middle">
        @csrf

        <h1 class="fs-20 fw-bold text-body">فراموشی رمز عبور</h1>
        <p class="fw-light text-body-secondary fs-14 fs-md-500 text-start mb-35">ایمیل خود را وارد کنید تا لینک بازیابی برایتان ارسال شود.</p>

        <div class="position-relative">
            <label class="form-group rounded-3 fw-light p-14 d-flex align-items-center justify-content-between gap-2">
                <input type="email" name="email" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " inputmode="email" dir="ltr" required autocomplete="off" autofocus>
                <span class="form-label text-body-secondary fw-light fs-13">ایمیل</span>
                <x-authkit::icons.sms-icon color="var(--bs-secondary-color)" />
            </label>
        </div>
        <span id="email_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>

        <button type="submit" class="submit-btn mt-30 rounded-3 fw-medium fs-14">ارسال لینک بازیابی</button>
        <a href="{{ route('login') }}" class="d-block text-body-secondary text-decoration-none mt-16 text-center fw-medium fs-13">بازگشت به ورود</a>
    </form>
@endsection
