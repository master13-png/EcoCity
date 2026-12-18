<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class Teams
{
    public function __construct(private Membership $membership) {}

    public function index()
    {
        $q = rows('teams')->leftJoin('users', 'captain_id', '=', 'users.id')
            ->select('teams.*', 'users.name as captain')
            ->selectSub(rows('members')->selectRaw('count(*)')->whereColumn('team_id', 'teams.id')
                ->whereNull('ended'), 'size')
            ->selectSub(rows('bookings')->selectRaw('count(*)')->whereColumn('team_id', 'teams.id')
                ->where('status', 'yes'), 'confirmed')
            ->whereLike('teams.name', '%'.request('q').'%');
        if (! auth()->user()->admin || ! request('all')) {
            $q->whereNull('ended');
        }
        if (request('free')) {
            $q->having('size', '<', config('ecocity.max_team_size'));
        }
        $q->orderBy(request('size') ? 'size' : 'teams.name');

        return view('teams', ['items' => pageList($q, 12)]);
    }

    public function edit($id = null)
    {
        $team = $id ? recordOf('teams', $id) : null;
        if ($team) {
            Gate::authorize('captain', $team);
        } else {
            Gate::authorize('member');
        }

        return view('team-form', compact('team'));
    }

    public function save(TeamRequest $r, $id = null)
    {
        Gate::authorize('member');

        return DB::transaction(function () use ($r, $id) {
            if ($id) {
                Gate::authorize('captain', recordOf('teams', $id, true));
                saveRow('teams', $r->validated(), $id);
            } else {
                $id = saveRow('teams', $r->validated() + ['captain_id' => auth()->id()]);
                $this->membership->join(auth()->id(), recordOf('teams', $id));
            }

            return success("/teams/$id");
        }, 3);
    }

    public function action(TeamRequest $r, $id, $action, int $target = 0)
    {
        return DB::transaction(function () use ($r, $id, $action, $target) {
            $team = recordOf('teams', $id, true);
            abort_if($team->ended, 404);
            $user = auth()->id();
            if (in_array($action, ['leave', 'apply', 'withdraw'])) {
                Gate::authorize('member');
                if ($action === 'leave') {
                    $this->membership->leave($user, $team, 'Вышел сам');
                } else {
                    $this->membership->apply($team, $action === 'withdraw');
                }

                return success('/teams');
            }
            if ($action === 'remove' && auth()->user()->admin) {
                Gate::authorize('admin');
                $this->membership->leave($target, $team, 'Исключён администратором');

                return success();
            }
            Gate::authorize('captain', $team);
            switch ($action) {
                case 'accept':
                case 'reject':
                    $this->membership->decide($team, $target, $action === 'accept', $r->validated('reason'));
                    break;
                case 'remove':
                    abort_if($user === $target, 403);
                    $this->membership->leave($target, $team, 'Исключён капитаном');
                    break;
                case 'transfer':
                    abort_unless(roster($id)->contains($target) && $user !== $target, 404);
                    saveRow('teams', ['captain_id' => $target], $id);
                    inform(roster($id), 'Новый капитан — '.recordOf('users', $target)->name);
                    break;
                case 'invite':
                    $token = Str::random(48);
                    saveRow('invites', [
                        'team_id' => $id, 'digest' => hash('sha256', $token), 'uses' => 0, 'revoked' => false,
                        'expires' => now()->addHours(config('ecocity.invite_ttl_hours')),
                    ]);

                    return back()->with('link', url("invite/$token"));
                case 'revoke':
                    abort_unless(recordOf('invites', $target, true)->team_id === $team->id, 404);
                    saveRow('invites', ['revoked' => true], $target);
                    break;
                default:abort(404);
            }

            return success();
        }, 3);
    }

    public function invitation($token)
    {
        return DB::transaction(function () use ($token) {
            $invite = rows('invites')->where('digest', hash('sha256', $token))
                ->where('revoked', false)->where('uses', '<', config('ecocity.invite_max_uses'))
                ->where('expires', '>', now())->lockForUpdate()->first() ?? abort(404);
            $team = recordOf('teams', $invite->team_id, true);
            abort_if($team->ended, 404);
            if (request()->isMethod('get')) {
                if (! auth()->check()) {
                    session()->put('url.intended', url()->current());
                }

                return view('invite', compact('team'));
            }
            Gate::authorize('member');
            $this->membership->join(auth()->id(), $team);
            saveRow('invites', ['uses' => $invite->uses + 1], $invite->id);

            return success("/teams/$team->id");
        }, 3);
    }
}
