<?php

return [

    // -------------------------------------
    // Auth Mode (web or api)
    // -------------------------------------
    'app_mode' => 'web',


    // -------------------------------------
    // Font
    // -------------------------------------
    'font' => [
        'family' => 'ExampleFont',
        'fallback' => 'Tahoma, Arial, sans-serif',
        'weights' => [
            400 => 'fonts/example-font/ExampleFont-Regular.woff2',
            500 => 'fonts/example-font/ExampleFont-Medium.woff2',
            700 => 'fonts/example-font/ExampleFont-Bold.woff2',
        ],
    ],


    // -------------------------------------
    // Redirects
    // -------------------------------------
    'redirects' => [

        // web redirects
        'web' => [
            'login' => '/dashboard',
            'logout' => '/login',
            'two_factor_challenge' => '/two-factor/challenge',
            'email_verification' => '/dashboard',
        ],

        // api redirect URLs
        'api' => [
            'oauth_success' => '',
            'oauth_failure' => '',
            'two_factor_challenge' => '',
            'password_reset' => '',
            'email_verification' => '',
        ],

    ],


    // -------------------------------------
    // Features
    // -------------------------------------
    'features' => [
        'registration' => true,
        'google_login' => true,
        'two_factor_authentication' => true,
        'update_profile_information' => true,
        'change_password' => true,
        'security_activities' => true,
        'password_reset' => true,
    ],



    // -------------------------------------
    // 2FA Authentication
    // -------------------------------------
    'two_factor' => [
        'challenge_expire_minutes' => 10,
        'setup_expire_minutes' => 10,
        'recovery_code_length' => 12,
        'recovery_codes_count' => 6,
    ],



    // -------------------------------------
    // Rate Limits
    // -------------------------------------
    'rate_limits' => [

        'authkit_pages' => [
            'ip' => ['max_attempts' => 120, 'decay_minutes' => 30],
        ],

        'authkit_login' => [
            'ip' => ['max_attempts' => 60, 'decay_minutes' => 30],
            'email' => ['max_attempts' => 10, 'decay_minutes' => 30],
        ],

        'authkit_logout' => [
            'ip' => ['max_attempts' => 30, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 15, 'decay_minutes' => 30],
        ],

        'authkit_register' => [
            'ip' => ['max_attempts' => 20, 'decay_minutes' => 30],
            'email' => ['max_attempts' => 5, 'decay_minutes' => 30],
        ],

        'authkit_verification_verify' => [
            'ip' => ['max_attempts' => 30, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 10, 'decay_minutes' => 30],
        ],

        'authkit_resend_verification_email' => [
            'ip' => ['max_attempts' => 30, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 1, 'decay_minutes' => 2],
        ],

        'authkit_forgot_password' => [
            'ip' => ['max_attempts' => 30, 'decay_minutes' => 30],
            'email' => ['max_attempts' => 5, 'decay_minutes' => 30],
        ],

        'authkit_reset_password' => [
            'ip' => ['max_attempts' => 30, 'decay_minutes' => 30],
            'email' => ['max_attempts' => 10, 'decay_minutes' => 30],
        ],

        'authkit_confirm_password' => [
            'ip' => ['max_attempts' => 30, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 10, 'decay_minutes' => 30],
        ],

        'authkit_two_factor_enable' => [
            'ip' => ['max_attempts' => 15, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 10, 'decay_minutes' => 30],
        ],

        'authkit_two_factor_disable' => [
            'ip' => ['max_attempts' => 15, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 10, 'decay_minutes' => 30],
        ],

        'authkit_two_factor_generate_recovery_code' => [
            'ip' => ['max_attempts' => 15, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 5, 'decay_minutes' => 30],
        ],

        'authkit_two_factor_verify' => [
            'ip' => ['max_attempts' => 15, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 10, 'decay_minutes' => 30],
        ],

        'authkit_update_profile' => [
            'ip' => ['max_attempts' => 30, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 10, 'decay_minutes' => 30],
        ],

        'authkit_change_password' => [
            'ip' => ['max_attempts' => 20, 'decay_minutes' => 30],
            'user' => ['max_attempts' => 5, 'decay_minutes' => 30],
        ],

        'authkit_terminate_sessions' => [
            'ip' => ['max_attempts' => 10, 'decay_minutes' => 1],
            'user' => ['max_attempts' => 5, 'decay_minutes' => 1],
        ],
    ],
];
