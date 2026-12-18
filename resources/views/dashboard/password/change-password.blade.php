@extends('authkit::layouts.dashboard')
@section('page_title', 'تغییر گذرواژه')
@authkitVite(['resources/vendor/authkit/js/dashboard/change-password.js'])



@section('haed')
    <a href="{{ route('dashboard') }}" class="fw-medium fs-13 text-body text-decoration-none">
        <x-authkit::icons.arrow-right-icon :width="21" :height="21" color="var(--bs-body-color)" />
        بازگشت
    </a>
    <h1 class="text-body fs-4 fw-bold mt-4">تغییر گذرواژه</h1>
    <p class="text-body-secondary fs-13 mb-0 lh-lg">گذرواژه حساب خود را به‌روزرسانی کنید تا امنیت حساب کاربری شما حفظ شود.</p>
@endsection



@section('content')
    <div class="card bg-body-secondary rounded-4">

        <!-- --------------------------------------- -->
        <!-- Card Header -->
        <!-- --------------------------------------- -->
        <div class="card-header py-20 bg-transparent">
            <h6 class="fs-14 fs-md-16 mb-0 fw-medium">تغییر گذرواژه</h6>
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Body -->
        <!-- --------------------------------------- -->
        <div class="card-body">
            <div class="row g-3">

                <!-- --------------------------------------- -->
                <!-- Password Information -->
                <!-- --------------------------------------- -->
                <div class="col-12 col-md-6">
                    <h4 class="fw-medium fs-14 text-body mb-3">نکات امنیتی</h4>
                    <ul class="text-body-secondary fw-light fs-13 mb-0 ps-4 lh-lg">
                        <li class="mb-0 mb-md-1">گذرواژه باید حداقل ۸ کاراکتر داشته باشد.</li>
                        <li class="mb-0 mb-md-1">از ترکیب حروف بزرگ و کوچک، اعداد و نمادها استفاده کنید.</li>
                        <li class="mb-0 mb-md-1">از گذرواژه‌های تکراری در حساب‌های دیگر استفاده نکنید.</li>
                        <li class="mb-1">تاریخ تولد و شماره تلفن خود را به‌عنوان گذرواژه انتخاب نکنید.</li>
                    </ul>
                </div>


                <!-- --------------------------------------- -->
                <!-- Change Password Form -->
                <!-- --------------------------------------- -->
                <div class="col-12 col-md-6">
                    <form id="change-password-form" action="{{ route('password.change') }}" method="POST" novalidate>
                        @csrf

                        <!-- Current Password -->
                        <div class="position-relative">
                            <label class="form-group rounded-3 fw-light p-14 @error('current_password') is-invalid @enderror d-flex align-items-center justify-content-between gap-2">
                                <input type="password" name="current_password" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " required dir="ltr" autocomplete="off" autofocus>
                                <span class="form-label text-body-secondary fw-light fs-13">گذرواژه فعلی</span>
                                <x-authkit::icons.lock-icon color="var(--bs-secondary-color)" />
                            </label>
                        </div>
                        <span id="current_password_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>


                        <!-- New Password -->
                        <div class="position-relative mt-12">
                            <label class="form-group rounded-3 fw-light p-14 @error('new_password') is-invalid @enderror d-flex align-items-center justify-content-between gap-2">
                                <input type="password" name="new_password" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " required dir="ltr" autocomplete="new-password">
                                <span class="form-label text-body-secondary fw-light fs-13">گذرواژه جدید</span>
                                <x-authkit::icons.lock-icon color="var(--bs-secondary-color)" />
                            </label>
                        </div>
                        <span id="new_password_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>


                        <!-- Confirm Password -->
                        <div class="position-relative mt-12">
                            <label class="form-group rounded-3 fw-light p-14 @error('new_password_confirmation') is-invalid @enderror d-flex align-items-center justify-content-between gap-2">
                                <input type="password" name="new_password_confirmation" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " required dir="ltr" autocomplete="new-password">
                                <span class="form-label text-body-secondary fw-light fs-13">تکرار گذرواژه</span>
                                <x-authkit::icons.lock-icon color="var(--bs-secondary-color)" />
                            </label>
                        </div>
                        <span id="new_password_confirmation_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>

                    </form>
                </div>

            </div>
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Footer -->
        <!-- --------------------------------------- -->
        <div class="card-footer bg-transparent text-end">
            <button type="submit" id="submit-change-password-form" form="change-password-form" class="submit-btn rounded-4 fw-medium fs-13">تغییر گذرواژه</button>
        </div>
    </div>
@endsection