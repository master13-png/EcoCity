<?php

namespace App;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AccountController
{
    public function login(AccountRequest $r)
    {
        Gate::authorize('guest');
        $key = $r->email.'|'.$r->ip();
        if (RateLimiter::tooManyAttempts($key, config('ecocity.login_max_attempts'))) {
            return back()->withInput($r->only('email'))->withErrors([
                'email' => __('eco.rate', ['seconds' => RateLimiter::availableIn($key)]),
            ]);
        }
        if (! Auth::attempt($r->validated(), $r->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            journal('users', null, 'failed');

            return back()->withInput($r->only('email'))->withErrors(['email' => __('eco.login')]);
        }
        if (auth()->user()->blocked) {
            Auth::logout();

            return back()->withErrors(['email' => __('eco.blocked')]);
        }
        RateLimiter::clear($key);
        journal('users', auth()->id(), 'login');
        $r->session()->regenerate();

        return redirect()->intended('/teams');
    }

    public function save(AccountRequest $r)
    {
        Gate::authorize($r->is('register') ? 'guest' : 'account');
        $data = $r->validated();
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $id = saveRow('users', $data, auth()->id());
        if ($r->is('register')) {
            Auth::loginUsingId($id);

            return redirect()->intended('/teams');
        }

        return success();
    }

    public function password(AccountRequest $r)
    {
        Gate::authorize('account');
        saveRow('users', ['temporary' => false, 'password' => bcrypt($r->password),
            'remember_token' => Str::random(60)], auth()->id());
        rows('sessions')->where('user_id', auth()->id())->where('id', '!=', session()->getId())->delete();

        return success('/profile');
    }

    public function logout()
    {
        Gate::authorize('account');
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return success('/', 'Вы вышли из системы');
    }

    public function profile()
    {
        $events = rows('events')->join('bookings', 'bookings.event_id', '=', 'events.id')
            ->join('participants', 'participants.booking_id', '=', 'bookings.id')
            ->where('participants.user_id', auth()->id())->where('bookings.status', 'yes')
            ->select('events.*', 'participants.present')->orderBy('starts')->get();
        $preferences = rows('applications')->where('email', auth()->user()->email)
            ->where('status', 'yes')->first();

        return view('account', compact('events', 'preferences'));
    }
}
