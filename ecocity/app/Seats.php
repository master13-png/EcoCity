<?php

namespace App;

class Seats
{
    public function free($event)
    {
        return $event->capacity - rows('participants')
            ->join('bookings', 'booking_id', '=', 'bookings.id')
            ->where('event_id', $event->id)->where('status', 'yes')->count();
    }

    public function snapshot($id, $ids)
    {
        rows('participants')->where('booking_id', $id)->delete();
        foreach ($ids as $user) {
            rows('participants')->insert(['booking_id' => $id, 'user_id' => $user, 'created_at' => now()]);
        }
    }

    public function conflict($event, $team)
    {
        return rows('events')->join('bookings', 'event_id', '=', 'events.id')
            ->where('active_team', $team)->where('event_id', '!=', $event->id)
            ->where('starts', '<', $event->ends)->where('ends', '>', $event->starts)->first();
    }

    public function promote($event)
    {
        if ($event->status !== 'open' || now()->lt($event->opens) || now()->gte($event->closes)) {
            return;
        }
        $free = $this->free($event);
        $queue = rows('bookings')->where('event_id', $event->id)->where('status', 'wait')
            ->oldest()->orderBy('id')->lockForUpdate()->get();
        foreach ($queue as $booking) {
            $ids = roster($booking->team_id);
            if ($ids->count() > $free || $ids->count() < config('ecocity.min_team_size')) {
                continue;
            }
            if ($this->conflict($event, $booking->team_id)) {
                continue;
            }
            saveRow('bookings', ['status' => 'yes'], $booking->id);
            $this->snapshot($booking->id, $ids);
            $free -= $ids->count();
            inform($ids, "Регистрация подтверждена — $event->name");
        }
    }

    public function sync($team)
    {
        $ids = roster($team);
        $active = rows('bookings')->where('active_team', $team)->orderBy('event_id')
            ->lockForUpdate()->get();
        foreach ($active as $booking) {
            $event = recordOf('events', $booking->event_id, true);
            if (in_array($event->status, ['done', 'cancelled'])) {
                continue;
            }
            $args = ['event' => $event->name];
            rejectIf($event->status === 'closed' || now()->gte($event->closes), 'frozen', $args);
            if ($booking->status === 'yes') {
                $min = config('ecocity.min_team_size');
                rejectIf($ids->count() < $min, 'minimum', compact('min'));
                $required = $ids->count() - rows('participants')->where('booking_id', $booking->id)->count();
                $available = $this->free($event);
                rejectIf($required > $available, 'overflow', $args + compact('required', 'available'));
            }
            if ($ids->isEmpty()) {
                saveRow('bookings', ['status' => 'left'], $booking->id);
            } else {
                $this->snapshot($booking->id, $ids);
            }
            $this->promote($event);
        }
    }
}
