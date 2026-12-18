<?php

namespace App;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class EventAdmin
{
    public function edit($id = null)
    {
        return view('event-form', ['event' => $id ? recordOf('events', $id) : null]);
    }

    public function save(EventRequest $r, Seats $seats, $id = null)
    {
        Gate::authorize('admin');

        return DB::transaction(function () use ($r, $seats, $id) {
            $data = $r->eventData();
            $old = $id ? recordOf('events', $id, true) : null;
            $data['version'] = ($old->version ?? 0) + 1;
            if ($old) {
                rejectIf($old->version !== $r->integer('version'), 'stale');
                $changed = collect($data)->diffAssoc((array) $old);
                if (! in_array($old->status, ['draft', 'open'])) {
                    rejectIf($changed->hasAny(['capacity', 'starts', 'ends']), 'Сроки и лимит зафиксированы.');
                }
                rejectIf($data['capacity'] < $old->capacity - $seats->free($old), 'Лимит ниже числа участников.');
                if ($changed->hasAny(['starts', 'ends', 'address'])) {
                    $ids = rows('participants')->join('bookings', 'booking_id', '=', 'bookings.id')
                        ->where('event_id', $id)->where('status', 'yes')->pluck('user_id');
                    inform($ids, "Изменилось время или место — $old->name");
                }
            } else {
                $data['status'] = 'draft';
            }
            if ($r->hasFile('image') || $r->boolean('remove')) {
                $data['image'] = $r->hasFile('image') ? Pictures::store($r->file('image')) : null;
                Pictures::remove($old->image ?? null);
            }
            $id = saveRow('events', $data, $id);
            if ($old && $old->capacity < $data['capacity']) {
                $seats->promote(recordOf('events', $id));
            }

            return success("/events/$id");
        });
    }

    public function action(ActionRequest $r, Lifecycle $service, $id, $action)
    {
        Gate::authorize('admin');
        if ($action === 'status') {
            $service->transition($id, $r->status, $r->reason);

            return success();
        }

        return DB::transaction(function () use ($id, $action, $r) {
            $event = recordOf('events', $id, true);
            if ($action === 'delete') {
                abort_unless($event->status === 'draft', 403);
                Pictures::remove($event->image);
                rows('history')->where('event_id', $id)->delete();
                rows('events')->delete($id);
                journal('events', $id, 'delete');

                return success('/events');
            }
            abort_unless($action === 'attendance' && $event->status === 'done', 403);
            rejectIf(now()->gt(Carbon::parse($event->ends)->addDays(7)), 'Срок отметки истёк.');
            $ids = rows('bookings')->where('event_id', $id)->where('status', 'yes')->pluck('id');
            $people = rows('participants')->whereIn('booking_id', $ids)->get();
            foreach ($people as $p) {
                saveRow('participants', ['present' => in_array($p->id, $r->input('present', []))], $p->id);
            }
            DB::afterCommit(fn () => cache()->forget('stats'));

            return success();
        });
    }
}
