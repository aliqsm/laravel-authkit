<?php

namespace Aliqsm\LaravelAuthkit\Http\Responses\Auth;

class GoogleLoginResponse
{
    public function toResponse(string $result)
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            $redirects = config('authkit.redirects.api');
            return match ($result) {
                'success' => redirect($redirects['oauth_success']),
                'two_factor' => redirect($redirects['two_factor_challenge']),
                'invalid_google_user' => redirect($redirects['oauth_failure'] . '?error=invalid_google_user'),
                'oauth_failed' => redirect($redirects['oauth_failure'] . '?error=oauth_failed'),
                default => redirect($redirects['oauth_failure'] . '?error=oauth_failed'),
            };
        }


        // -------------------------------------
        // Web Response
        // -------------------------------------
        $redirects = config('authkit.redirects.web');
        return match ($result) {
            'success' => redirect(url($redirects['login'])),
            'two_factor' => redirect(url($redirects['two_factor_challenge'])),
            'invalid_google_user' => redirect()->route('login.form')->withErrors(['email' => 'اطلاعات حساب گوگل تأیید نشد.']),
            'oauth_failed' => redirect()->route('login.form')->withErrors(['email' => 'ارتباط با گوگل ناموفق بود. لطفاً دوباره تلاش کنید.']),
            default => redirect()->route('login.form')->withErrors(['email' => 'ورود با گوگل ناموفق بود. دوباره تلاش کنید.']),
        };
    }
}
