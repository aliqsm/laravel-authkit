@extends('authkit::layouts.auth')
@section('page_title', 'تأیید حساب کاربری')
@authkitVite(['resources/vendor/authkit/js/auth/verification-email.js'])


@section('content')
    <form id="send-verification-email-form" action="{{ route('verification.send') }}" method="POST" novalidate class="w-100 position-absolute top-50 start-50 translate-middle">
        @csrf

        <h1 class="text-body fw-bold fs-20 text-center mb-2">تأیید حساب کاربری</h1>
        <p class="fw-light text-body-secondary fs-14 fs-md-500 lh-lg text-start mt-20 mb-0">
            با سلام
            <br>
            لحظاتی پیش ایمیل تأیید حساب به آدرس ایمیل شما ارسال شد. چنانچه تا
            <strong class="fw-medium text-body">۲ دقیقه</strong>
            آینده ایمیلی دریافت نکردید، لطفاً مجدداً درخواست ارسال ایمیل تأیید را ثبت کنید.
        </p>

        <button type="submit" class="submit-btn mt-30 rounded-3 fw-medium fs-14">ارسال مجدد لینک تایید</button>
    </form>
@endsection
