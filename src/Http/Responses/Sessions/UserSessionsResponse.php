<?php

namespace Aliqsm\LaravelAuthkit\Http\Responses\Sessions;

class UserSessionsResponse
{
    public function toResponse($sessions)
    {
        // -------------------------------------
        // API Response
        // -------------------------------------
        if (config('authkit.app_mode') === 'api') {
            return response()->json([
                'data' => [
                    'sessions' => $sessions,
                ],
            ]);
        }
        

        // -------------------------------------
        // Web Response
        // -------------------------------------
        return view('authkit::dashboard.sessions.index', [
            'sessions' => $sessions,
        ]);
    }
}
