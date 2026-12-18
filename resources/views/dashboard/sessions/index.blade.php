@php  use Illuminate\Support\Carbon; @endphp

@extends('authkit::layouts.dashboard')
@section('page_title', 'نشست‌ها')
@authkitVite(['resources/vendor/authkit/js/dashboard/terminate-other-sessions.js'])



@section('haed')
    <a href="{{ route('dashboard') }}" class="fw-medium fs-13 text-body text-decoration-none">
        <x-authkit::icons.arrow-right-icon :width="21" :height="21" color="var(--bs-body-color)" />
        بازگشت
    </a>
    <h1 class="text-body fs-4 fw-bold mt-4">دستگاه‌ها و نشست‌ها</h1>
    <p class="text-body-secondary fs-13 mb-0 lh-lg">مشاهده و مدیریت دستگاه‌هایی که با حساب کاربری شما وارد شده‌اند</p>
@endsection



@section('content')

    <!-- ----------------------------------- -->
    <!-- Sessions List -->
    <!-- ----------------------------------- -->
    <div class="card bg-body-secondary rounded-4">

        <!-- --------------------------------------- -->
        <!-- Card Header -->
        <!-- --------------------------------------- -->
        <div class="card-header py-20 bg-transparent d-flex align-items-center justify-content-between">
            <h6 class="fs-14 fs-md-16 mb-0 fw-medium">دستگاه‌های متصل</h6>
            <span class="text-body-secondary fs-12">{{ count($sessions) }} نشست فعال</span>
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Body -->
        <!-- --------------------------------------- -->
        <div class="card-body">

            @forelse($sessions as $session)
                @php
                    $isMobile = in_array($session->device, ['iPhone', 'iPad', 'Android'], true);
                    $isDesktop = in_array($session->device, ['Windows', 'Mac', 'Linux'], true);
                    $isFirst = $loop->first;
                    $isLast = $loop->last;
                @endphp


                <div class="d-flex align-items-center gap-3 {{ $isFirst ? 'pb-16' : 'py-16' }} {{ $isLast ? 'pb-0' : 'border-bottom' }}">

                    <!-- Device Icon -->
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-3 bg-body-tertiary" style="width: 45px; height: 45px;">
                        @if ($isMobile)
                            <x-authkit::icons.mobile-icon color="var(--bs-secondary-color)" />
                        @elseif ($isDesktop)
                            <x-authkit::icons.monitor-icon color="var(--bs-secondary-color)" />
                        @else
                            <x-authkit::icons.security-icon color="var(--bs-secondary-color)" />
                        @endif
                    </div>

                    <!-- Device Information -->
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold fs-14 text-body">{{ $session->device ?: 'دستگاه ناشناس' }}</span>
                            @if ($session->isCurrent)
                                <span class="badge bg-success-subtle text-success fs-11 fw-medium" style="padding: 6px 12px;">دستگاه فعلی</span>
                            @endif
                        </div>

                        <div>
                            <span class="fw-light text-body-secondary fs-10">آخرین فعالیت:</span>
                            <span class="fw-medium text-body fs-11">{{ Carbon::parse($session->last_activity)->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <span class="text-body-secondary fs-13">هیچ نشست فعالی یافت نشد.</span>
                </div>
            @endforelse
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Footer -->
        <!-- --------------------------------------- -->
        @if ($sessions && count($sessions) > 1)
            <div class="card-footer bg-transparent text-end">
                <button type="button" class="submit-btn rounded-4 fw-medium fs-13" data-bs-toggle="modal" data-bs-target="#logoutSessionsModal">خروج از سایر نشست‌ها</button>
            </div>
        @endif
    </div>



    <!-- ----------------------------------- -->
    <!-- Logout Other Devices Modal -->
    <!-- ----------------------------------- -->
    <div class="modal fade" id="logoutSessionsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h6 class="fs-16 mb-0 fw-medium">خروج از سایر نشست‌ها</h6>
                    <button type="button" class="btn-close border-0" style="outline: none !important" data-bs-dismiss="modal"></button>
                </div>


                <!-- Modal Content -->
                <form novalidate id="terminate-other-sessions-form" action="{{ route('sessions.destroy') }}" method="POST" class="modal-body">
                    @csrf

                    <p class="text-body-secondary fw-light fs-14">با این کار از تمام دستگاه‌های دیگر خارج می‌شوید و نشست فعلی شما فعال باقی می‌ماند.</p>
                    <p class="text-body fw-light fs-14 mb-0">جهت ادامه رمز عبور خود را وارد کنید:</p>

                    <div class="position-relative mt-14">
                        <label class="form-group rounded-3 fw-light p-14 d-flex align-items-center justify-content-between gap-2">
                            <input type="password" name="password" class="form-control bg-transparent @error('password') is-invalid @enderror rounded-0 border-0 p-0" placeholder=" " required dir="ltr" autocomplete="current-password">
                            <span class="form-label text-body-secondary fw-light fs-13">گذرواژه فعلی</span>
                            <x-authkit::icons.lock-icon color="var(--bs-secondary-color)" />
                        </label>
                    </div>
                    <span id="password_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>
                </form>


                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="submit" class="submit-btn rounded-4 fw-medium fs-13" id="submit-terminate-sessions-form" form="terminate-other-sessions-form">خروج از سایر نشست‌ها</button>
                </div>
            </div>
        </div>
    </div>

@endsection