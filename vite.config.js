import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [

                // --------------------------------------
                // CSS
                // --------------------------------------
                'resources/vendor/authkit/css/app.css',
                'resources/vendor/authkit/css/custom-class/fs.css',
                'resources/vendor/authkit/css/custom-class/margin.css',
                'resources/vendor/authkit/css/custom-class/padding.css',
                'resources/vendor/authkit/css/layout.css',

                // --------------------------------------
                // JS
                // --------------------------------------
                'resources/vendor/authkit/js/app.js',
                'resources/vendor/authkit/js/auth/login.js',
                'resources/vendor/authkit/js/auth/logout.js',
                'resources/vendor/authkit/js/auth/forgot-password.js',
                'resources/vendor/authkit/js/auth/register.js',
                'resources/vendor/authkit/js/auth/auth-form.js',
                'resources/vendor/authkit/js/auth/confirm-password.js',
                'resources/vendor/authkit/js/auth/reset-password.js',
                'resources/vendor/authkit/js/auth/verification-email.js',
                'resources/vendor/authkit/js/auth/two-factor-challenge.js',
                'resources/vendor/authkit/js/auth/two-factor-setup.js',
                'resources/vendor/authkit/js/dashboard/change-password.js',
                'resources/vendor/authkit/js/dashboard/update-profile.js',
                'resources/vendor/authkit/js/dashboard/regenerate-recovery-codes.js',
                'resources/vendor/authkit/js/dashboard/disable-two-factor.js',
                'resources/vendor/authkit/js/dashboard/terminate-other-sessions.js',
            ],
            buildDirectory: 'vendor/authkit/build',  // =>  را در این مسیر قرار بده Build خروجی
            hotFile: 'storage/authkit-vite.hot',
        }),
    ],

    build: {
        manifest: 'manifest.json',
        emptyOutDir: true,
    },
});