@extends('authkit::layouts.dashboard')
@section('page_title', 'کدهای بازیابی تأیید دو مرحله‌ای')

@authkitVite(['resources/js/dashboard/regenerate-recovery-codes.js', 'resources/js/dashboard/disable-two-factor.js'])



@section('haed')
    <a href="{{ route('dashboard') }}" class="fw-medium fs-13 text-body text-decoration-none">
        <x-authkit::icons.arrow-right-icon :width="21" :height="21" color="var(--secondary)" />
        بازگشت
    </a>
    <h1 class="fs-4 fw-bold mt-4">امنیت و تأیید دو مرحله‌ای</h1>
    <p class="fs-13 text-secondary mb-0 lh-lg">وضعیت تأیید دو مرحله‌ای و کدهای بازیابی حساب کاربری خود را مدیریت کنید.</p>
@endsection




@section('content')

    <!-- --------------------------------------- -->
    <!-- Two-Factor Authentication Status -->
    <!-- --------------------------------------- -->
    <div class="card rounded-4 mb-35">
     
        <!-- --------------------------------------- -->
        <!-- Card Header -->
        <!-- --------------------------------------- -->
        <div class="card-header py-20 bg-transparent">
            <h6 class="fs-14 fs-md-16 mb-0 fw-medium">وضعیت تأیید دو مرحله‌ای</h6>
        </div>

        
        <!-- --------------------------------------- -->
        <!-- Card Body -->
        <!-- --------------------------------------- -->
        <div class="card-body">
            <div class="d-flex align-items-center gap-3">
                <!-- Icon -->
                <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-3 bg-light" style="width: 45px; height: 45px;">
                    <x-authkit::icons.security-icon color="var(--secondary)" />
                </div>

                <div>
                    <h6 class="fs-14 fw-medium mb-1">تأیید دو مرحله‌ای</h6>
                    <span class="badge text-bg-success fw-medium">فعال</span>
                </div>
            </div>

            <p class="fs-13 text-secondary lh-lg mt-3 mb-0">
                با غیرفعال‌سازی این قابلیت، تأیید کد امنیتی هنگام ورود به حساب حذف می‌شود و امنیت حساب شما کاهش می‌یابد.
            </p>
        </div>
        

        <!-- --------------------------------------- -->
        <!-- Card Footer -->
        <!-- --------------------------------------- -->
        <div class="card-footer text-end">
            <form id="disable-two-factor-form" action="{{ route('two-factor.disable') }}" method="POST">
                @csrf
                <button id="submit-disable-two-factor" type="submit" class="btn btn-outline-danger px-4 py-12 rounded-3 fw-medium fs-13">
                    غیرفعال‌سازی تأیید دو مرحله‌ای
                </button>
            </form>
        </div>
    </div>




    <!-- ----------------------------------- -->
    <!-- Two-Factor Recovery Codes -->
    <!-- ----------------------------------- -->
    <div class="card rounded-4">
        <!-- --------------------------------------- -->
        <!-- Card Header -->
        <!-- --------------------------------------- -->
        <div class="card-header py-20 bg-transparent">
            <h6 class="fs-14 fs-md-16 mb-0 fw-medium">مدیریت کدهای بازیابی</h6>
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Body -->
        <!-- --------------------------------------- -->
        <div class="card-body">
            <div class="mb-4">
                <h6 class="fs-14 fw-medium mb-3">نکات مهم</h6>

                <ul class="text-secondary fw-light fs-13 mb-0 ps-4 lh-lg">
                    <li class="mb-0 mb-md-1">کدهای بازیابی را در مکانی امن نگهداری کنید.</li>
                    <li class="mb-0 mb-md-1">در صورت عدم دسترسی به اپلیکیشن احراز هویت، از یکی از این کدها برای ورود استفاده کنید.</li>
                    <li class="mb-1">هر کد فقط یک‌بار قابل استفاده است. با تولید کدهای جدید، تمام کدهای قبلی باطل می‌شوند.</li>
                </ul>
            </div>

            <!-- Recovery Codes -->
            <div id="recovery-codes" class="bg-light p-3 p-md-4 rounded-3 border position-relative">

                @forelse (session('recovery_codes', []) as $recovery_code)
                    <div class="d-flex align-items-center justify-content-center py-1">
                        <span class="fw-medium font-monospace text-center" dir="ltr">
                            {{ $recovery_code }}
                        </span>
                    </div>
                @empty
                    <p class="text-secondary fw-light fs-13 mb-0 lh-lg">
                        کد بازیابی جدیدی برای نمایش وجود ندارد.
                        برای دریافت کدهای جدید، روی دکمه «تولید کد جدید» کلیک کنید.
                    </p>
                @endforelse

                <button type="button" id="copy-recovery-codes" class="btn p-1 border-0 position-absolute top-0 end-0 {{ session('recovery_codes', []) ? '' : 'd-none' }}" style="outline: none !important">
                    <span class="copy-icon">
                        <x-authkit::icons.copy-icon2 color="var(--secondary)" width="22" height="22" />
                    </span>
                    <span class="tick-icon d-none">
                        <x-authkit::icons.tick-icon color="var(--secondary)" width="18" height="22" />
                    </span>
                </button>
            </div>
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Footer -->
        <!-- --------------------------------------- -->
        <div class="card-footer text-end">
            <form id="regenerate-recovery-codes-form" action="{{ route('two-factor.recovery-code.regenerate') }}" method="POST">
                @csrf
                <button id="submit-regenerate-recovery-codes" type="submit" class="btn btn-outline-dark px-4 py-12 rounded-3 fw-medium fs-13">
                    تولید مجدد کدهای بازیابی
                </button>
            </form>
        </div>
    </div>
@endsection
