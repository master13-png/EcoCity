<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class Directory
{
    public function index()
    {
        $q = rows('users')->leftJoin('members', 'users.id', '=', 'members.active_user')
            ->leftJoin('teams', 'team_id', '=', 'teams.id')
            ->select('users.*', 'teams.name as team', 'teams.captain_id');
        if ($term = request('q')) {
            $digits = preg_replace('/\\D/', '', $term);
            if (strlen($digits) === 11) {
                $digits = '7'.substr($digits, 1);
            }
            $q->where(function ($b) use ($term, $digits) {
                $b->whereLike('users.name', "%$term%")->orWhereLike('email', "%$term%");
                if ($digits) {
                    $b->orWhereLike('phone', "%$digits%");
                }
            });
        }
        foreach (['team_id' => 'member', 'blocked' => 'blocked'] as $column => $key) {
            if (request($key) === 'yes') {
                $q->whereNotNull($column);
            }
            if (request($key) === 'no') {
                $q->whereNull($column);
            }
        }
        $q->orderBy(request('date') ? 'users.created_at' : 'users.name', request('desc') ? 'desc' : 'asc')
            ->orderBy('users.id');
        if (request()->is('users/export.csv')) {
            return Csv::download('users.csv', ['Имя', 'Телефон', 'Почта', 'Команда', 'Статус', 'Регистрация'],
                $q->lazy()->map(fn ($u) => [
                    $u->name, telephone($u->phone), $u->email, $u->team.($u->captain_id === $u->id ? ' (Капитан)' : ''),
                    $u->blocked ? 'Заблокирован' : 'Активен', almaty($u->created_at),
                ]));
        }

        return view('users', ['items' => pageList($q)]);
    }

    public function change(ActionRequest $r, Membership $service, int $id, $action)
    {
        Gate::authorize('admin');

        return DB::transaction(function () use ($r, $service, $id, $action) {
            $user = recordOf('users', $id, true);
            abort_if($user->admin, 403);
            $team = rows('members')->where('active_user', $id)->value('team_id');
            if ($team && $action === 'block') {
                $service->leave($id, recordOf('teams', $team, true), 'Заблокирован');
            }
            saveRow('users', ['blocked' => $action === 'block' ? $r->reason : null], $id);

            return success();
        }, 3);
    }
}
