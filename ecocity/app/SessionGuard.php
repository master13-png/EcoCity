<?php

namespace App;

use Illuminate\Support\Facades\Auth;

class SessionGuard
{
    public function handle($request, $next)
    {
        $user = $request->user();
        if ($user?->blocked) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect('/login')->withErrors(['email' => __('eco.blocked')]);
        }
        if ($user?->temporary && ! $request->is('profile/password', 'logout')) {
            return redirect('/profile/password');
        }

        return $next($request);
    }
}
