<?php

namespace Aliqsm\LaravelAuthkit\Http\Responses\Auth;

use Illuminate\Http\Request;

class LoginResponse
{
    public function toResponse(Request $request, string $result)
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            $nextStep = match ($result) {
                'two_factor' => 'two-factor-challenge-form',
                'success' => 'dashboard',
            };

            return response()->json([
                'message' => 'درحال ورود...',
                'data' => [
                    'next_step' => $nextStep,
                ],
            ]);
        }


        // -------------------------------------
        // Web Response
        // -------------------------------------
        $redirect = match ($result) {
            'two_factor' => url(config('authkit.redirects.web.two_factor_challenge')),
            'success' => url(config('authkit.redirects.web.login')),
        };

        return response()->json([
            'message' => 'درحال ورود...',
            'data' => [
                'redirect' => $redirect,
            ],
        ]);
    }
}
