<?php

namespace Aliqsm\LaravelAuthkit\Http\Responses\Password;

use Illuminate\Http\Request;

class ChangePasswordResponse
{
    public function toResponse(Request $request)
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            return response()->json([
                'message' => 'رمز عبور با موفقیت تغییر یافت.',
                'data' => [
                    'password_changed' => true,
                ],
            ]);
        }


        // -------------------------------------
        // Web Response
        // -------------------------------------
        return response()->json([
            'message' => 'رمز عبور با موفقیت تغییر یافت.',
            'data' => [
                'redirect' => route('dashboard'),
            ],
        ]);
    }
}
