<?php

namespace App;

class Reports
{
    private function period()
    {
        $q = rows('events');
        foreach (['from' => '>=', 'to' => '<='] as $key => $op) {
            if (request($key)) {
                $q->whereRaw("date(starts + interval 5 hour) $op ?", [request($key)]);
            }
        }

        return $q;
    }

    private function people()
    {
        return $this->period()->join('bookings', 'events.id', '=', 'event_id')
            ->join('participants', 'booking_id', '=', 'bookings.id')->where('bookings.status', 'yes');
    }

    public function index()
    {
        $counts = $this->people()->groupBy('event_id')->selectRaw('event_id,count(*) as total');
        $summary = $this->period()->leftJoinSub($counts, 'sizes', 'events.id', '=', 'sizes.event_id')
            ->groupBy('direction_id')->selectRaw("
direction_id, sum(status='draft') as drafts,
sum(status='open') as opened, sum(status='closed') as closed,
sum(status='done') as done, sum(status='cancelled') as cancelled,
round(avg(coalesce(total,0)/capacity)*100,1) as occupancy
");
        $people = $this->people()->groupBy('direction_id')->selectRaw("
direction_id,count(distinct team_id) as teams,count(distinct user_id) as volunteers,
round(avg(if(events.status='done',coalesce(present,0),null))*100,1) as attendance
");
        $items = rows('directions')->leftJoinSub($summary, 's', 'directions.id', '=', 's.direction_id')
            ->leftJoinSub($people, 'p', 'directions.id', '=', 'p.direction_id')->get();
        $top = $this->people()->join('users', 'users.id', '=', 'participants.user_id')
            ->where('events.status', 'done')->where('present', true)->groupBy('users.id')
            ->selectRaw('users.name,count(*) as visits')->orderByDesc('visits')->limit(10)->get();
        $events = pageList($this->period()->latest('starts'));

        return view('reports', compact('items', 'top', 'events'));
    }

    public function detail(int $id)
    {
        $event = recordOf('events', $id);
        $query = $this->people()->join('teams', 'team_id', '=', 'teams.id')
            ->join('users', 'participants.user_id', '=', 'users.id')->where('events.id', $id)
            ->select('teams.name as team', 'users.name', 'present')->orderBy('teams.id')->orderBy('users.id');
        if (request()->is('*.csv')) {
            return Csv::download("event-$id.csv", ['Команда', 'Имя', 'Присутствие'],
                $query->lazy()->map(fn ($p) => [$p->team, $p->name, is_null($p->present) ? '—' : ($p->present ? 'Да' : 'Нет')]));
        }

        return view('report', ['event' => $event, 'items' => $query->get()]);
    }
}
