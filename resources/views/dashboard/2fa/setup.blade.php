@extends('authkit::layouts.dashboard')
@section('page_title', 'فعال‌سازی تأیید دو مرحله‌ای')

@authkitVite(['resources/js/auth/two-factor-setup.js'])



@section('haed')
    <a href="{{ route('dashboard') }}" class="fw-medium fs-13 text-body text-decoration-none">
        <x-authkit::icons.arrow-right-icon :width="21" :height="21" color="var(--secondary)" />
        بازگشت
    </a>
    <h1 class="fs-4 fw-bold mt-4">فعال‌سازی تأیید دو مرحله‌ای</h1>
    <p class="fs-13 text-secondary mb-0 lh-lg">با فعال‌سازی این قابلیت، امنیت حساب کاربری خود را افزایش دهید.</p>
@endsection



@section('content')
    <div class="card rounded-4">

        <!-- --------------------------------------- -->
        <!-- Card Header -->
        <!-- --------------------------------------- -->
        <div class="card-header py-20 bg-transparent">
            <h6 class="fs-14 fs-md-16 mb-0 fw-medium">راه‌اندازی تأیید دو مرحله‌ای</h6>
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Body -->
        <!-- --------------------------------------- -->
        <form id="two-factor-enable-form" action="{{ route('two-factor.enable') }}" method="POST" novalidate>
            @csrf

            <div class="card-body">
                <div class="row g-4">

                    <!-- ----------------------------------- -->
                    <!-- Step 1: Scan QR Code -->
                    <!-- ----------------------------------- -->
                    <div class="col-12 col-md-6">
                        <div class="h-100">
                            <h6 class="fs-14 fw-medium mb-3">۱. اسکن کد QR</h6>
                            <p class="fs-13 text-secondary fw-light lh-lg mb-3">کد QR زیر را با اپلیکیشن احراز هویت گوشی خود اسکن کنید. در صورت نیاز، می‌توانید کلید راه‌اندازی را به‌صورت دستی وارد کنید.</p>

                            <div class="text-center">
                                <div class="d-inline-block p-3 bg-light rounded-3 border">
                                    {!! $qrImage !!}
                                </div>
                            </div>

                            <div class="mt-3 bg-light border rounded-3 p-2 d-flex align-items-center justify-content-end gap-3">
                                <span id="secret-key" class="font-monospace overflow-x-auto fs-13" dir="ltr">{{ $secret }}</span>

                                <button type="button" id="copy-2fa-secret" class="bg-transparent border-0 flex-shrink-0 p-1" style="min-width: 30px; min-height: 30px; outline: none !important"
                                    data-secret="{{ $secret }}">
                                    <span class="copy-icon">
                                        <x-authkit::icons.copy-icon2 :width="22" :height="22" color="var(--secondary)" />
                                    </span>
                                    <span class="tick-icon d-none">
                                        <x-authkit::icons.tick-icon :width="18" :height="18" color="var(--secondary)" />
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ----------------------------------- -->
                    <!-- Step 2: Verify OTP -->
                    <!-- ----------------------------------- -->
                    <div class="col-12 col-md-6">
                        <div class="h-100">
                            <h6 class="fs-14 fw-medium mb-3">۲. وارد کردن کد تأیید</h6>

                            <p class="fs-13 text-secondary fw-light lh-lg mb-3">
                                پس از اسکن کد QR، اپلیکیشن احراز هویت یک کد ۶ رقمی تولید می‌کند. این کد برای تأیید و تکمیل فرایند فعال‌سازی استفاده می‌شود.
                            </p>

                            <p class="fs-13 text-secondary fw-light lh-lg mb-4">
                                کد نمایش‌داده‌شده در اپلیکیشن را در کادر زیر وارد کنید تا تأیید دو مرحله‌ای برای حساب شما فعال شود.
                            </p>

                            <div class="position-relative">
                                <label class="form-group rounded-3 fw-light p-14 d-flex align-items-center justify-content-between gap-2">
                                    <input type="text" name="code" class="form-control rounded-0 border-0 p-0 text-center" placeholder=" " maxlength="6" required autocomplete="off" inputmode="numeric"
                                        pattern="[0-9]{6}">
                                    <span class="form-label text-secondary fw-light fs-13">کد ۶ رقمی</span>
                                    <x-authkit::icons.key-icon color="var(--secondary)" />
                                </label>
                                <span id="code_error" class="fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>


        <!-- --------------------------------------- -->
        <!-- Card Footer -->
        <!-- --------------------------------------- -->
        <div class="card-footer text-end">
            <button type="submit" id="submit-two-factor-enable-form" form="two-factor-enable-form" class="btn btn-dark px-4 py-12 rounded-3 fw-medium fs-13">تأیید و فعال‌سازی</button>
        </div>
    </div>
@endsection
