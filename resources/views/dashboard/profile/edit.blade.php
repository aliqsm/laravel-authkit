@extends('authkit::layouts.dashboard')
@section('page_title', 'ویرایش حساب')
@authkitVite('resources/vendor/authkit/js/dashboard/update-profile.js')



@section('haed')
    <a href="{{ route('dashboard') }}" class="fw-medium fs-13 text-body text-decoration-none">
        <x-authkit::icons.arrow-right-icon :width="21" :height="21" color="var(--bs-body-color)" />
        بازگشت
    </a>
    <h1 class="text-body fs-4 fw-bold mt-4">ویرایش حساب</h1>
    <p class="text-body-secondary fs-13 mb-0 lh-lg">اطلاعات شخصی و مشخصات حساب کاربری خود را ویرایش کنید.</p>
@endsection



@section('content')
    <div class="card bg-body-secondary rounded-4">

        <!-- --------------------------------------- -->
        <!-- Card Header -->
        <!-- --------------------------------------- -->
        <div class="card-header py-20 bg-transparent">
            <h6 class="fs-14 fs-md-16 mb-0 fw-medium">اطلاعات حساب کاربری</h6>
        </div>


        <!-- --------------------------------------- -->
        <!-- Card Body -->
        <!-- --------------------------------------- -->
        <form id="edit-profile-form" class="card-body" action="{{ route('profile.update') }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                <!-- Name -->
                <div class="col-12 col-md-6">
                    <div class="position-relative">
                        <label class="form-group rounded-3 fw-light p-14 @error('name') is-invalid @enderror d-flex align-items-center justify-content-between gap-2">
                            <input type="text" name="name" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required autofocus>
                            <span class="form-label text-body-secondary fw-light fs-13">نام</span>
                        </label>
                    </div>
                    <span id="name_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>
                </div>

                <!-- Email -->
                <div class="col-12 col-md-6">
                    <div class="position-relative">
                        <label class="form-group rounded-3 fw-light p-14 @error('email') is-invalid @enderror d-flex align-items-center justify-content-between gap-2">
                            <input type="email" name="email" class="form-control bg-transparent rounded-0 border-0 p-0" placeholder=" " value="{{ old('email', $user->email) }}" maxlength="255" required disabled>
                            <span class="form-label text-body-secondary fw-light fs-13">ایمیل</span>
                        </label>
                    </div>
                    <span id="email_error" class="d-block fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>
                </div>
            </div>
        </form>


        <!-- --------------------------------------- -->
        <!-- Card Footer -->
        <!-- --------------------------------------- -->
        <div class="card-footer bg-transparent text-end">
            <button type="submit" id="submit-edit-profile-form" form="edit-profile-form" class="submit-btn rounded-4 fw-medium fs-13">ذخیره تغییرات</button>
        </div>
    </div>
@endsection