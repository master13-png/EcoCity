<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class Applications
{
    public function submit(AccountRequest $r)
    {
        Gate::authorize('guest');
        $url = '/volunteer/thanks';
        if ($r->filled('website')) {
            return success($url, 'Заявка принята');
        }
        $key = 'application:'.$r->ip();
        abort_if(RateLimiter::tooManyAttempts($key, config('ecocity.volunteer_form_rate_limit')), 429);
        RateLimiter::hit($key, 3600);

        return DB::transaction(function () use ($r, $url) {
            $data = $r->safe()->except(['format', 'consent']);
            $data['times'] = json_encode($data['times']);
            $id = saveRow('applications', $data + ['status' => 'pending']);
            inform(rows('users')->where('admin', true)->pluck('id'), "Новая заявка волонтёра №$id");

            return success($url, "Заявка №$id принята");
        });
    }

    public function index()
    {
        $q = rows('applications')->where('status', request('status') ?: 'pending');
        $term = '%'.request('q').'%';
        $q->where(fn ($b) => $b->whereLike('name', $term)->orWhereLike('email', $term));

        return view('applications', ['items' => pageList($q->oldest())]);
    }

    public function review(ReviewRequest $r, int $id)
    {
        Gate::authorize('admin');

        return DB::transaction(function () use ($r, $id) {
            $a = recordOf('applications', $id, true);
            rejectIf($a->status !== 'pending', 'reviewed', compact('id'));
            $result = 'Заявка рассмотрена';
            $message = 'Заявка отклонена. '.$r->reason;
            if ($r->decision === 'yes') {
                rejectIf(rows('users')->where('email', $a->email)->exists(), 'email');
                rejectIf(rows('users')->where('phone', $a->phone)->exists(), 'Телефон уже используется.');
                $password = Str::password(12);
                $user = saveRow('users', [
                    'name' => $a->name, 'phone' => $a->phone, 'email' => $a->email,
                    'password' => bcrypt($password), 'temporary' => true,
                ]);
                $message = "Временный пароль для входа в EcoCity — $password";
                if ($a->team) {
                    $team = rows('teams')->where('active_name', Str::squish($a->team))->lockForUpdate()->first();
                    if ($team) {
                        saveRow('requests', ['team_id' => $team->id, 'user_id' => $user, 'status' => 'pending']);
                        inform([$team->captain_id], "Заявка на вступление от $a->name");
                    } else {
                        $result = 'Пользователь создан. Команда не найдена.';
                    }
                }
            }
            saveRow('applications', ['status' => $r->decision, 'reason' => $r->validated('reason')], $id);
            Mail::to($a->email)->send(new Letter($message));

            return success(null, $result);
        });
    }
}
