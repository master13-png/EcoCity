@php
    $path = "/events/$event->id";
    $team = auth()->check() ? myTeam() : null;
    $phase = App\Phase::from($event->status);
    $items = rows('bookings')->join('teams','teams.id','=','team_id')
        ->where('event_id',$event->id)->orderBy('bookings.id')
        ->select('bookings.*','teams.name')->get();
    $people = rows('participants')->join('users','user_id','=','users.id')
        ->whereIn('booking_id',$items->pluck('id'))
        ->select('participants.*','users.name')->get()->groupBy('booking_id');
    $waiting = $items->where('status','wait')->values();
    $mine = $team ? $items->firstWhere('active_team',$team->id) : null;
    $description = Str::limit(strip_tags($event->description),159,'…',true);
    $image = App\Catalog::image($event,1200);
@endphp
<x-layout :title="$event->name" :description="$description" :image="$image">
    <p><a href="/events">← Мероприятия</a> · {{ $event->category }}</p>
    <h1>{{ $event->name }}</h1>
    <div class="grid">
        <section>
            <img class="photo" src="{{ $image }}" alt="">
            <p class="text">{{ $event->description }}</p>
        </section>
        <article>
            <b>{{ $phase->label() }}</b>
            <h2>{{ $event->address }}</h2>
            <p>{{ almaty($event->starts) }} — {{ almaty($event->ends) }}</p>
            <p>{{ (strtotime($event->ends)-strtotime($event->starts))/60 }} минут</p>
            <p>Регистрация с {{ almaty($event->opens) }} до {{ almaty($event->closes) }}</p>
            <strong>Занято {{ $event->taken }} · Свободно {{ $event->free }}</strong>
            <p>В очереди команд — {{ $waiting->count() }}</p>
            <p class="text">{{ $event->reason }}</p>
            @if($mine)
                <p>{{ App\Booking::from($mine->status)->label() }}</p>
                @if($mine->status === 'wait')
                    Позиция №{{ $waiting->search($mine)+1 }}
                @else
                    {{ $people->get($mine->id,collect())->contains('user_id',auth()->id())
                        ? 'Вы в составе' : 'Вы не в составе' }}
                @endif
            @elseif($team)
                <p>Ваша команда не зарегистрирована.</p>
            @endif
            @if($event->status === 'open' && now()->lt($event->opens))
                <p>Регистрация начнётся {{ almaty($event->opens) }}</p>
            @elseif($event->status === 'open' && now()->lt($event->closes))
                @guest
                    <a class="btn" href="/login">Войти для регистрации команды</a>
                @else
                    @if($team && $team->captain_id === auth()->id())
                        @if($mine)
                            <x-post to="{{ $path }}/cancel">Отменить участие</x-post>
                        @elseif(roster($team->id)->count() > $event->free)
                            <x-post to="{{ $path }}/wait">Встать в лист ожидания</x-post>
                        @else
                            <x-post to="{{ $path }}/register">Зарегистрировать команду</x-post>
                        @endif
                    @endif
                @endguest
            @endif
        </article>
    </div>
    <h2>Команды</h2>
    @foreach($items as $item)
        @continue($item->status !== 'yes' && !auth()->user()?->admin)
        <article>
            <strong>{{ $item->name }}</strong> · {{ $people->get($item->id,collect())->count() }} чел.
            @can('admin')
                <p>{{ App\Booking::from($item->status)->label() }} {{ $item->reason }}</p>
                <p>{{ $people->get($item->id,collect())->implode('name',', ') }}</p>
                @if($item->active_team && in_array($event->status,['open','closed']))
                    <x-post to="{{ $path }}/remove/{{ $item->id }}" reason>Исключить</x-post>
                @endif
            @endcan
        </article>
    @endforeach
    @can('admin')
        @include('event-admin')
    @endcan
</x-layout>
