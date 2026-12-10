@extends('authkit::layouts.dashboard')
@section('page_title', 'داشبورد')


@section('haed')
    <h1 class="fs-4 fw-bold mb-2">تنظیمات حساب</h1>
    <p class="fs-14 text-secondary mb-0 lh-lg">امنیت حساب و نشست‌های فعال خود را مدیریت کنید.</p>
@endsection



@section('content')

    <!-- --------------------------------------- -->
    <!-- Account Management -->
    <!-- --------------------------------------- -->
    <section>
        <div class="list-group bg-white border rounded-4 overflow-hidden">

            <!-- Edit Account -->
            @if (config('authkit.features.update_profile_information', true))
                <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action border-0 d-flex align-items-center justify-content-between ps-16 pe-12 py-16 text-decoration-none">
                    <div class="d-flex align-items-center gap-3">
                        <x-authkit::icons.user-icon3 color="var(--secondary)" />
                        <h3 class="fw-medium mb-0 fs-14 text-body">ویرایش حساب</h3>
                    </div>
                    <x-authkit::icons.arrow-left-icon3 :width="22" :height="22" color="var(--secondary)" />
                </a>
            @endif

            <!-- Admin Dashboard -->
            @if (auth()->user()->isAdmin())
                <a href="{{ route('dashboard.index') }}" class="list-group-item list-group-item-action border-0 border-top d-flex align-items-center justify-content-between ps-16 pe-12 py-16 text-decoration-none">
                    <div class="d-flex align-items-center gap-3">
                        <x-authkit::icons.diagram-icon color="var(--secondary)" />
                        <h3 class="fw-medium mb-0 fs-14 text-body">پنل مدیریت</h3>
                    </div>
                    <x-authkit::icons.arrow-left-icon3 :width="22" :height="22" color="var(--secondary)" />
                </a>
            @endif
        </div>
    </section>



    <!-- --------------------------------------- -->
    <!-- Security -->
    <!-- --------------------------------------- -->
    <section class="mt-25">
        <div class="list-group bg-white border rounded-4 overflow-hidden">
            <!-- Change Password -->
            @if (config('authkit.features.change_password', true))
                <a href="{{ route('password.edit') }}" class="list-group-item list-group-item-action border-0 border-bottom d-flex align-items-center justify-content-between ps-16 pe-12 py-16 text-decoration-none">
                    <div class="d-flex align-items-center gap-3">
                        <x-authkit::icons.lock-icon color="var(--secondary)" />
                        <h3 class="fw-medium mb-0 fs-14 text-body">گذرواژه</h3>
                    </div>
                    <x-authkit::icons.arrow-left-icon3 :width="22" :height="22" color="var(--secondary)" />
                </a>
            @endif

            <!-- Browser Sessions -->
            <a href="{{ route('sessions.index') }}" class="list-group-item list-group-item-action border-0 border-bottom d-flex align-items-center justify-content-between ps-16 pe-12 py-16 text-decoration-none">
                <div class="d-flex align-items-center gap-3">
                    <x-authkit::icons.monitor-mobbile-icon color="var(--secondary)" />
                    <h3 class="fw-medium mb-0 fs-14 text-body">نشست‌های مرورگر</h3>
                </div>
                <x-authkit::icons.arrow-left-icon3 :width="22" :height="22" color="var(--secondary)" />
            </a>

            <!-- Security Activities -->
            @if (config('authkit.features.security_activities', true))
                <a href="{{ route('security-activities.index') }}"
                    class="list-group-item list-group-item-action border-0 border-bottom d-flex align-items-center justify-content-between ps-16 pe-12 py-16 text-decoration-none">
                    <div class="d-flex align-items-center gap-3">
                        <x-authkit::icons.security-safe-icon color="var(--secondary)" />
                        <h3 class="fw-medium mb-0 fs-14 text-body">فعالیت‌های امنیتی</h3>
                    </div>
                    <x-authkit::icons.arrow-left-icon3 :width="22" :height="22" color="var(--secondary)" />
                </a>
            @endif

            <!-- Two Factor -->
            @if (config('authkit.features.two_factor_authentication', true))
                <a href="{{ route('two-factor.index') }}" class="list-group-item list-group-item-action border-0 d-flex align-items-center justify-content-between ps-16 pe-12 py-16 text-decoration-none">
                    <div class="d-flex align-items-center gap-3">
                        <x-authkit::icons.key-icon color="var(--secondary)" />
                        <h3 class="fw-medium mb-0 fs-14 text-body">احراز هویت دو مرحله‌ای</h3>
                    </div>
                    <x-authkit::icons.arrow-left-icon3 :width="22" :height="22" color="var(--secondary)" />
                </a>
            @endif
        </div>
    </section>


    <!-- --------------------------------------- -->
    <!-- Logout -->
    <!-- --------------------------------------- -->
    <section class="mt-25">
        <div class="list-group-item bg-white border rounded-4 d-flex align-items-center justify-content-between ps-16 pe-12 py-16 position-relative">
            <div class="d-flex align-items-center gap-3">
                <x-authkit::icons.logout-icon color="var(--secondary)" style="transform: rotate(180deg);"/>
                <h3 class="fw-medium mb-0 fs-14 text-body">خروج از حساب کاربری</h3>
            </div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="position-static">
                @csrf
                <button type="submit" class="btn border-0 position-static p-0">
                    <span class="position-absolute top-0 start-0 w-100 h-100"></span>
                    <x-authkit::icons.arrow-left-icon3 :width="22" :height="22" color="var(--secondary)" />
                </button>
            </form>
        </div>
    </section>


@endsection
