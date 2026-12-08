<?php

namespace Aliqsm\LaravelAuthkit\Http\Responses\Auth;

use Illuminate\Http\Request;

class LogoutResponse
{
    public function toResponse(Request $request)
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            return response()->json([
                'message' => 'خروج از حساب موفقیت‌آمیز بود.',
            ]);
        }

        
        // -------------------------------------
        // Web Response
        // -------------------------------------
        return response()->json([
            'message' => 'خروج از حساب موفقیت‌آمیز بود.',
            'data' => [
                'redirect' => url(config('authkit.redirects.web.logout')),
            ],
        ]);
    }
}