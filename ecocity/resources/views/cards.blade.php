@php
    $mine = auth()->check() && ($club = myTeam())
        ? rows('bookings')->where('active_team',$club->id)->pluck('status','event_id')
        : [];
@endphp
<div class="grid">
    @forelse($events as $event)
        <article class="card">
            <a href="/events/{{ $event->id }}">
                <img class="photo" src="{{ App\Catalog::image($event) }}" alt="">
                <span class="badge">{{ App\Phase::from($event->status)->label() }}</span>
            </a>
            <b>{{ $event->category }}</b>
            <h3><a href="/events/{{ $event->id }}">{{ $event->name }}</a></h3>
            <p>{{ Str::limit($event->description,195) }}</p>
            <p>{{ almaty($event->starts) }} – {{ almaty($event->ends,'H:i') }}<br>
                {{ $event->address }}</p>
            <p>Занято {{ $event->taken }} · Свободно {{ $event->free }}</p>
            @isset($mine[$event->id])
                <p>{{ App\Booking::from($mine[$event->id])->label() }}</p>
            @endisset
            <a href="/events/{{ $event->id }}">Подробнее →</a>
        </article>
    @empty
        <p>Подходящих мероприятий пока нет.</p>
    @endforelse
</div>
