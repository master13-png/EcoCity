<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class Lifecycle
{
    public function allowed($event)
    {
        $next = Phase::from($event->status)->next();
        if (now()->gte($event->closes) || now()->gte($event->starts)) {
            $next = array_diff($next, ['open']);
        }
        if (now()->lt($event->ends)) {
            $next = array_diff($next, ['done']);
        }
        if (rows('bookings')->where('event_id', $event->id)->exists()) {
            $next = array_diff($next, ['draft']);
        }

        return $next;
    }

    public function transition($id, $status, $reason = null, $automatic = false)
    {
        return DB::transaction(function () use ($id, $status, $reason, $automatic) {
            $event = recordOf('events', $id, true);
            if ($automatic && ($event->status !== 'open' || now()->lt($event->closes))) {
                return false;
            }
            rejectIf(! in_array($status, $this->allowed($event)), 'transition', [
                'from' => Phase::from($event->status)->label(), 'to' => Phase::from($status)->label(),
            ]);
            rejectIf($status === 'cancelled' && mb_strlen((string) $reason) < 10, 'Укажите причину отмены.');
            saveRow('events', ['status' => $status, 'version' => $event->version + 1,
                'reason' => $status === 'cancelled' ? $reason : null], $id);
            saveRow('history', [
                'event_id' => $id, 'previous' => $event->status, 'status' => $status,
                'user_id' => auth()->id(), 'reason' => $reason,
            ]);
            $bookings = rows('bookings')->where('event_id', $id)->whereNotNull('active_team')
                ->lockForUpdate()->get();
            foreach ($bookings as $booking) {
                if ($status === 'closed' && $booking->status === 'wait') {
                    saveRow('bookings', ['status' => 'expired'], $booking->id);
                    inform([recordOf('teams', $booking->team_id)->captain_id], "Лист ожидания истёк — $event->name");
                }
                if ($status === 'cancelled') {
                    saveRow('bookings', ['status' => 'cancelled'], $booking->id);
                    $users = roster($booking->team_id);
                    $message = "Мероприятие «{$event->name}» отменено. $reason";
                    inform($users, $message);
                    foreach (rows('users')->whereIn('id', $users)->pluck('email') as $email) {
                        Mail::to($email)->queue((new Cancellation($message))->afterCommit());
                    }
                }
            }
            DB::afterCommit(fn () => cache()->forget('stats'));

            return true;
        }, 3);
    }
}
