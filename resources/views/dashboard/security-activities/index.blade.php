@extends('authkit::layouts.dashboard')
@section('page_title', 'فعالیت‌های امنیتی')



@section('haed')
    <a href="{{ route('dashboard') }}" class="fw-medium fs-13 text-body text-decoration-none">
        <x-authkit::icons.arrow-right-icon :width="21" :height="21" color="var(--secondary)" />
        بازگشت
    </a>
    <h1 class="fs-4 fw-bold mt-4">فعالیت‌های امنیتی</h1>
    <p class="fs-13 text-secondary mb-0 lh-lg">سوابق ورود و تغییرات امنیتی حساب کاربری خود را مشاهده و بررسی کنید.</p>
@endsection



@section('content')
    <div class="card rounded-4">

        <!-- --------------------------------------- -->
        <!-- Card Header -->
        <!-- --------------------------------------- -->
        <div class="card-header py-20 bg-transparent">
            <h6 class="fs-14 fs-md-16 mb-0 fw-medium">۲۰ فعالیت امنیتی اخیر</h6>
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

                    $isImportant = in_array($event, ['login_alert', 'password_changed', 'two_factor_disabled', '2fa_recovery_codes_empty']);
                    $isFirst = $loop->first;
                    $isLast = $loop->last;
                @endphp


                <div class="d-flex align-items-center gap-3 {{ $isFirst ? 'pb-16' : 'py-16' }} {{ $isLast ? 'pb-0' : 'border-bottom' }}">
                    <!-- Icon -->
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-3 bg-light" style="width: 45px; height: 45px;">
                        <x-authkit::icons.security-icon color="var(--secondary)" />
                    </div>

                    <!-- Activity Information -->
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-medium fs-14 text-body">{{ $action }}</span>
                            @if ($isImportant)
                                <span class="badge bg-danger-subtle text-danger fw-medium fs-11">مهم</span>
                            @endif
                        </div>
                        <span class="text-secondary fs-12 d-block mt-1">{{ $activity->created_at?->format('H:i - Y/m/d') }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <span class="text-secondary fs-13">هنوز فعالیت امنیتی ثبت نشده است</span>
                </div>
            @endforelse
        </div>
    </div>
@endsection
