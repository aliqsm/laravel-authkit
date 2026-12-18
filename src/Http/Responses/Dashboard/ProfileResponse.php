<?php

namespace Aliqsm\LaravelAuthkit\Http\Responses\Dashboard;


class ProfileResponse
{
    // ------------------------------------
    // Edit Profile
    // ------------------------------------
    public function edit($user)
    {
        if (config('authkit.app_mode') === 'api') {
            return response()->json([
                'data' => [
                    'user' => $user
                ]
            ]);
        }

        return view('authkit::dashboard.profile.edit', [
            'user' => $user,
        ]);
    }



    // ------------------------------------
    // Update Profile
    // ------------------------------------
    public function update($user)
    {
        return response()->json([
            'message' => 'اطلاعات حساب با موفقیت به‌روزرسانی شد.',
            'data' => [
                'user' => [
                    'name' => $user->name,
                ],
            ]
        ]);
    }
}
