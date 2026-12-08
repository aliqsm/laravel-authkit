<?php

namespace Aliqsm\LaravelAuthkit\Http\Responses\TwoFactor;

class TwoFactorChallengeResponse
{
    // -------------------------------------
    // Expired Challenge
    // -------------------------------------
    public function expired()
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            return response()->json([
                'message' => 'مهلت تأیید دومرحله‌ای به پایان رسیده است. لطفاً دوباره وارد حساب خود شوید.',
            ], 401);
        }


        // -------------------------------------
        // Web Response
        // -------------------------------------
        return redirect()->route('login.form');
    }



    

    // -------------------------------------
    // Show Challenge
    // -------------------------------------
    public function show()
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            return response()->json([
                'data' => [
                    'two_factor_challenge' => true,
                ],
            ]);
        }


        // -------------------------------------
        // Web Response
        // -------------------------------------
        return view('authkit::auth.2fa-challenge');
    }





    // -------------------------------------
    // Verify Challenge
    // -------------------------------------
    public function verify()
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            return response()->json([
                'message' => 'ورود دومرحله‌ای با موفقیت انجام شد.',
                'data' => [
                    'authenticated' => true,
                ],
            ]);
        }


        // -------------------------------------
        // Web Response
        // -------------------------------------
        return response()->json([
            'message' => 'ورود با موفقیت انجام شد.',
            'data' => [
                'redirect' => route('dashboard'),
            ],
        ]);
    }
}
