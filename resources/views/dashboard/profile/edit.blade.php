@extends('authkit::layouts.dashboard')
@section('page_title', 'ویرایش حساب')
@authkitVite('resources/js/dashboard/update-profile.js')


@section('haed')
    <a href="{{ route('dashboard') }}" class="fw-medium fs-13 text-body text-decoration-none">
        <x-authkit::icons.arrow-right-icon :width="21" :height="21" color="var(--secondary)" />
        بازگشت
    </a>
    <h1 class="fs-4 fw-bold mt-4">ویرایش حساب</h1>
    <p class="fs-13 text-secondary mb-0 lh-lg">اطلاعات شخصی و مشخصات حساب کاربری خود را ویرایش کنید.</p>
@endsection




@section('content')
    <div class="card rounded-4">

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
                            <input type="text" name="name" class="form-control rounded-0 border-0 p-0" placeholder=" " value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required autofocus>
                            <span class="form-label text-secondary fw-light fs-13">نام</span>
                        </label>
                    </div>
                    <span id="name_error" class="fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>
                </div>

                <!-- Email -->
                <div class="col-12 col-md-6">
                    <div class="position-relative bg-light">
                        <label class="form-group rounded-3 fw-light p-14 @error('email') is-invalid @enderror d-flex align-items-center justify-content-between gap-2">
                            <input type="email" name="email" class="form-control rounded-0 border-0 p-0 bg-light text-secondary" placeholder=" " value="{{ old('email', $user->email) }}" maxlength="255"
                                autocomplete="email" required disabled>
                            <span class="form-label text-secondary fw-light fs-13">ایمیل</span>
                        </label>
                    </div>
                    <span id="email_error" class="fw-medium text-danger fs-12 ms-1 mt-1 d-none"></span>
                </div>
            </div>
        </form>


        <!-- --------------------------------------- -->
        <!-- Card Footer -->
        <!-- --------------------------------------- -->
        <div class="card-footer text-end">
            <button type="submit" id="submit-edit-profile-form" form="edit-profile-form" class="btn btn-dark px-30 py-12 rounded-3 fw-medium fs-12">ذخیره تغییرات</button>
        </div>
    </div>
@endsection
