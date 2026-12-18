@extends('authkit::layouts.dashboard')
@section('page_title', 'فعالیت‌های امنیتی')


@section('haed')
    <a href="{{ route('dashboard') }}" class="fw-medium fs-13 text-body text-decoration-none">
        <x-authkit::icons.arrow-right-icon :width="21" :height="21" color="var(--bs-body-color)" />
        بازگشت
    </a>
    <h1 class="text-body fs-4 fw-bold mt-4">فعالیت‌های امنیتی</h1>
    <p class="text-body-secondary fs-13 mb-0 lh-lg">سوابق ورود و تغییرات امنیتی حساب کاربری خود را مشاهده و بررسی کنید.</p>
@endsection



@section('content')
    <div class="card bg-body-secondary rounded-4">

        <!-- --------------------------------------- -->
        <!-- Card Header -->
        <!-- --------------------------------------- -->
        <div class="card-header py-20 bg-transparent d-flex align-items-center justify-content-between">
            <h6 class="fs-14 fs-md-16 mb-1 fw-medium">فعالیت‌های اخیر</h6>
            <span class="text-body-secondary fs-12">{{ count($activities) }} رویداد اخیر</span>
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Body -->
        <!-- --------------------------------------- -->
        <div class="card-body">

            @forelse ($activities as $activity)
                @php
                    $event = $activity->data['event'] ?? '';

                    $action = match ($event) {
                        'login_alert' => 'ورود به حساب کاربری',
                        'password_changed' => 'تغییر گذرواژه',
                        'two_factor_enabled' => 'فعال‌سازی تأیید دومرحله‌ای',
                        'two_factor_disabled' => 'غیرفعال‌سازی تأیید دومرحله‌ای',
                        '2fa_recovery_codes_regenerated' => 'تولید مجدد کدهای بازیابی',
                        '2fa_recovery_codes_empty' => 'اتمام کدهای بازیابی',
                        default => $activity->data['title'] ?? 'فعالیت امنیتی',
                    };
                @endphp


                <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">

                    <!-- Activity Icon -->
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-3 bg-body-tertiary" style="width: 42px; height: 42px;">
                        <x-authkit::icons.security-icon color="var(--bs-secondary-color)" />
                    </div>

                    <!-- Activity Information -->
                    <div class="flex-grow-1 overflow-hidden">
                        <span class="fw-medium fs-14 text-body">{{ $action }}</span>
                        <span class="text-body-secondary fs-12 d-block mt-1">
                            {{ $activity->created_at?->format('H:i') }}
                            <span class="mx-1">·</span>
                            {{ $activity->created_at?->format('Y/m/d') }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <div class="d-flex align-items-center justify-content-center mx-auto rounded-circle bg-body-tertiary mb-3" style="width: 56px; height: 56px;">
                        <x-authkit::icons.security-icon :width="26" :height="26" color="var(--bs-secondary-color)" />
                    </div>
                    <h6 class="fs-14 fw-medium text-body mb-2">هنوز فعالیتی ثبت نشده است</h6>
                    <p class="text-body-secondary fs-13 mb-0">سوابق امنیتی حساب شما در این بخش نمایش داده می‌شوند.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection