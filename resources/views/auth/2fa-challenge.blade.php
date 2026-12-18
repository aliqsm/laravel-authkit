@extends('authkit::layouts.auth')
@section('page_title', 'تأیید ورود دو مرحله‌ای')
@authkitVite(['resources/vendor/authkit/js/auth/two-factor-challenge.js'])


@section('content')
    <form id="two-factor-challenge-form" action="{{ route('two-factor.verify') }}" method="POST" novalidate class="w-100 position-absolute top-50 start-50 translate-middle">
        @csrf

        <h1 class="fs-20 fw-bold text-body">تأیید ورود دو مرحله‌ای</h1>
        <p class="fw-light text-body-secondary fs-14 fs-md-500 text-start mb-35">برای ادامه، کد احراز هویت یا کد بازیابی خود را وارد کنید.</p>

        <div class="position-relative">
            <label class="form-group rounded-3 fw-light p-14 d-flex align-items-center justify-content-between gap-2">
                <input type="text" name="code" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " required dir="ltr" autocomplete="one-time-code" autofocus>
                <span class="form-label text-body-secondary fw-light fs-13">کد تأیید یا بازیابی</span>
                <x-authkit::icons.key-icon color="var(--bs-secondary-color)" />
            </label>
        </div>
        <span id="code_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>

        <button type="submit" class="submit-btn mt-30 rounded-3 fw-medium fs-14">تأیید و ورود</button>
        <a href="{{ route('login') }}" class="d-block text-body-secondary text-decoration-none mt-16 text-center fw-medium fs-13">بازگشت به ورود</a>
    </form>
@endsection
