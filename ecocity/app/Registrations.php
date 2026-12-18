<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class Registrations
{
    public function __construct(private Seats $seats) {}

    public function handle(ActionRequest $r, int $id, string $action, int $target = 0)
    {
        return DB::transaction(function () use ($r, $id, $action, $target) {
            $event = recordOf('events', $id, true);
            if ($action === 'remove') {
                Gate::authorize('admin');
                $booking = recordOf('bookings', $target, true);
                abort_unless($booking->event_id === $id && $booking->active_team, 404);
                abort_unless(in_array($event->status, ['open', 'closed']), 403);
                saveRow('bookings', ['status' => 'removed', 'reason' => $r->reason], $target);
                inform(roster($booking->team_id), "Исключение из «{$event->name}». $r->reason");
                $this->seats->promote($event);

                return success();
            }
            $team = recordOf('teams', myTeam()->id ?? abort(403), true);
            Gate::authorize('captain', $team);
            $args = ['event' => $event->name, 'team' => $team->name];
            rejectIf($event->status !== 'open' || now()->gte($event->closes), 'closed', $args);
            rejectIf(now()->lt($event->opens), 'early', $args + ['datetime' => almaty($event->opens)]);
            $current = rows('bookings')->where('event_id', $id)->where('active_team', $team->id)->first();
            if ($action === 'cancel') {
                abort_unless($current, 404);
                saveRow('bookings', ['status' => 'left'], $current->id);
                $this->seats->promote($event);

                return success();
            }
            rejectIf($current, 'duplicate', $args);
            $people = roster($team->id);
            $required = $people->count();
            $min = config('ecocity.min_team_size');
            rejectIf($required < $min, 'minimum', compact('min'));
            $conflict = $this->seats->conflict($event, $team->id);
            rejectIf($conflict, 'clash', ['team' => $team->name, 'event' => $conflict->name ?? '']);
            $available = $this->seats->free($event);
            $wait = $action === 'wait';
            rejectIf(! $wait && $available < $required, 'seats', compact('required', 'available'));
            rejectIf($wait && $available >= $required, 'Есть места для регистрации.');
            $booking = saveRow('bookings', [
                'team_id' => $team->id, 'event_id' => $id, 'status' => $wait ? 'wait' : 'yes',
            ]);
            $this->seats->snapshot($booking, $people);
            if (! $wait) {
                inform($people, "Регистрация подтверждена — $event->name");
            }

            return success(null, $wait ? 'Команда в листе ожидания' : 'Регистрация подтверждена');
        }, 3);
    }
}
