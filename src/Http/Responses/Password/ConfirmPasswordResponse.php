<?php

namespace Aliqsm\LaravelAuthkit\Http\Responses\Password;

use Illuminate\Http\Request;

class ConfirmPasswordResponse
{
    public function toResponse(Request $request)
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            return response()->json([
                'message' => 'تأیید هویت با موفقیت انجام شد.',
                'data' => [
                    'password_confirmed' => true,
                ],
            ]);
        }


        // -------------------------------------
        // Web Response
        // -------------------------------------
        return response()->json([
            'message' => 'تأیید هویت با موفقیت انجام شد.',
            'data' => [
                'redirect' => redirect()->intended()->getTargetUrl(),
            ],
        ]);
    }
}
