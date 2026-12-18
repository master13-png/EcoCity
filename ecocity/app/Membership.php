<?php

namespace App;

use Illuminate\Support\Carbon;

class Membership
{
    public function __construct(private Seats $seats) {}

    public function eligible($user, $team)
    {
        $person = recordOf('users', $user, true);
        abort_if($person->blocked || $person->admin || $team->ended, 403);
        $current = rows('teams')->join('members', 'team_id', '=', 'teams.id')
            ->where('active_user', $user)->value('name');
        rejectIf($current, 'member', ['team' => $current]);
        $max = config('ecocity.max_team_size');
        rejectIf(roster($team->id)->count() >= $max, 'full', ['team' => $team->name, 'max' => $max]);
    }

    public function join($user, $team)
    {
        $this->eligible($user, $team);
        saveRow('members', ['team_id' => $team->id, 'user_id' => $user]);
        $others = rows('requests')->where('user_id', $user)->where('status', 'pending')->lockForUpdate()->get();
        foreach ($others as $other) {
            saveRow('requests', ['status' => 'voided'], $other->id);
            inform([$user], "Заявка №$other->id аннулирована");
        }
        $this->seats->sync($team->id);
    }

    public function leave($user, $team, $reason)
    {
        $members = roster($team->id);
        abort_unless($members->contains($user), 404);
        if ($team->captain_id === $user) {
            rejectIf($members->count() > 1, 'leave');
            saveRow('teams', ['captain_id' => null, 'ended' => now()], $team->id);
            rows('invites')->where('team_id', $team->id)->update(['revoked' => true]);
            $pending = rows('requests')->where('team_id', $team->id)->where('status', 'pending');
            inform($pending->pluck('user_id'), "Команда $team->name расформирована. Заявка аннулирована.");
            $pending->update(['status' => 'voided']);
        }
        $id = rows('members')->where('active_user', $user)->value('id');
        saveRow('members', ['ended' => now(), 'reason' => $reason], $id);
        $this->seats->sync($team->id);
        inform([$user], "$team->name — $reason");
    }

    public function apply($team, $withdraw)
    {
        $user = auth()->id();
        $last = rows('requests')->where('team_id', $team->id)->where('user_id', $user)
            ->latest('id')->lockForUpdate()->first();
        if ($withdraw) {
            abort_unless($last?->status === 'pending', 404);
            saveRow('requests', ['status' => 'withdrawn'], $last->id);

            return;
        }
        $this->eligible($user, $team);
        rejectIf($last?->status === 'pending', 'Заявка уже подана.');
        if ($last?->status === 'no') {
            $until = Carbon::parse($last->updated_at)->addHours(config('ecocity.reapply_cooldown_hours'));
            rejectIf($until->isFuture(), 'retry', ['team' => $team->name, 'datetime' => almaty($until)]);
        }
        saveRow('requests', ['team_id' => $team->id, 'user_id' => $user, 'status' => 'pending']);
        inform([$team->captain_id], 'Новая заявка в команду от '.auth()->user()->name);
    }

    public function decide($team, $id, $accept, $reason)
    {
        $item = recordOf('requests', $id, true);
        abort_unless($item->team_id === $team->id && $item->status === 'pending', 404);
        $status = $accept ? 'yes' : 'no';
        saveRow('requests', compact('status', 'reason'), $id);
        if ($accept) {
            $this->join($item->user_id, $team);
        }
        inform([$item->user_id], $team->name.' — '.Decision::from($status)->label().' '.$reason);
    }
}
