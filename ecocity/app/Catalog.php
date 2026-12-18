<?php

namespace App;

class Catalog
{
    public static function query()
    {
        $occupied = rows('participants')->join('bookings', 'booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'yes')->groupBy('event_id')
            ->selectRaw('event_id,count(*) as occupied');

        return rows('events')->leftJoinSub($occupied, 'counts', 'counts.event_id', '=', 'events.id')
            ->join('directions', 'direction_id', '=', 'directions.id')
            ->select('events.*', 'directions.name as category')
            ->selectRaw('coalesce(occupied,0) as taken,capacity-coalesce(occupied,0) as free')
            ->when(! auth()->user()?->admin, fn ($q) => $q->where('status', '!=', 'draft'));
    }

    public static function image($event, $size = 400)
    {
        $slug = ['park', 'river', 'street', 'greening'][$event->direction_id - 1] ?? 'sorting';

        return $event->image ? "/storage/{$event->image}-$size.webp" : "/images/event-$slug.jpg";
    }

    public function home()
    {
        $events = self::query()->whereIn('status', ['open', 'closed'])->where('starts', '>', now())
            ->orderByRaw("status='open' desc")->orderBy('starts')->limit(3)->get();
        $next = null;
        if (auth()->check() && ($team = myTeam())) {
            $next = rows('events')->join('bookings', 'events.id', '=', 'event_id')
                ->where('team_id', $team->id)->where('bookings.status', 'yes')
                ->where('starts', '>', now())->orderBy('starts')->value('events.id');
        }

        return view('home', compact('events', 'next'));
    }

    public function index()
    {
        $q = self::query();
        foreach (['direction_id', 'status'] as $key) {
            if (request()->filled($key)) {
                $q->where($key, request($key));
            }
        }
        foreach (['from' => '>=', 'to' => '<='] as $key => $op) {
            if (request()->filled($key)) {
                $q->whereRaw('date(starts + interval 5 hour) '.$op.' ?', [request($key)]);
            }
        }
        if (request('q')) {
            $term = '%'.request('q').'%';
            $q->where(fn ($b) => $b->whereLike('events.name', $term)->orWhereLike('address', $term));
        }
        if (request('free')) {
            $q->whereRaw('capacity > coalesce(occupied,0)');
        }
        if (request('sort') === 'free') {
            $q->orderByDesc('free');
        }
        $q->orderByRaw('starts < ?,if(starts < ?,-unix_timestamp(starts),unix_timestamp(starts))', [now(), now()]);
        $events = pageList($q, 9);

        return view('events', compact('events'));
    }

    public static function stats()
    {
        return cache()->remember('stats', now()->addMinutes(config('ecocity.stats_cache_minutes')), fn () => [
            'волонтёров' => rows('users')->where('admin', false)->whereNull('blocked')->count(),
            'команд' => rows('teams')->whereNull('ended')->count(),
            'мероприятий завершено' => rows('events')->where('status', 'done')->count(),
            'участий' => rows('participants')->join('bookings', 'booking_id', '=', 'bookings.id')
                ->join('events', 'event_id', '=', 'events.id')->where('events.status', 'done')
                ->where('bookings.status', 'yes')->where('present', true)->count(),
        ]);
    }
}
