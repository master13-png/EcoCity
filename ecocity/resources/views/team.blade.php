@php
    $me = auth()->user();
    $path = "/teams/$team->id";
    $members = rows('members')->join('users','user_id','=','users.id')
        ->where('team_id',$team->id)->select('members.*','users.name')->get();
    $requests = rows('requests')->join('users','user_id','=','users.id')
        ->where('team_id',$team->id)->where('status','pending')
        ->select('requests.*','users.name')->get();
    $bookings = rows('bookings')->join('events','event_id','=','events.id')
        ->where('team_id',$team->id)->select('bookings.*','events.name')->get();
@endphp
<x-layout :title="$team->name">
    <h1>{{ $team->name }}</h1>
    <p class="text">{{ $team->description }}</p>
    @if(!$me->admin && !$team->ended)
        @if(!myTeam())
            @if($requests->contains('user_id',$me->id))
                <x-post to="{{ $path }}/withdraw">Отозвать заявку</x-post>
            @else
                <x-post to="{{ $path }}/apply">Подать заявку</x-post>
            @endif
        @elseif(myTeam()->id === $team->id)
            <x-post to="{{ $path }}/leave">Покинуть команду</x-post>
        @endif
    @endif
    <h2>Состав команды</h2>
    @foreach($members as $member)
        @continue($member->ended && !$me->admin)
        <article>
            <strong>{{ $member->name }}</strong> · с {{ almaty($member->created_at) }}
            @if($member->ended)
                до {{ almaty($member->ended) }} · {{ $member->reason }}
            @elseif($member->user_id === $team->captain_id)
                · Капитан
            @elseif($me->admin || $me->id === $team->captain_id)
                <x-post to="{{ $path }}/remove/{{ $member->user_id }}">Исключить</x-post>
                @can('captain',$team)
                    <x-post to="{{ $path }}/transfer/{{ $member->user_id }}" password>
                        Передать капитанство
                    </x-post>
                @endcan
            @endif
        </article>
    @endforeach
    <h2>Регистрации</h2>
    @forelse($bookings as $item)
        <p><a href="/events/{{ $item->event_id }}">{{ $item->name }}</a>
            · {{ App\Booking::from($item->status)->label() }}</p>
    @empty
        <p>Пока нет регистраций.</p>
    @endforelse
    @can('captain',$team)
        <a class="btn" href="{{ $path }}/edit">Изменить команду</a>
        <h2>Заявки</h2>
        @foreach($requests as $item)
            <article>
                <h3>{{ $item->name }}</h3>
                <x-post to="{{ $path }}/accept/{{ $item->id }}">Одобрить</x-post>
                <form method="post" action="{{ $path }}/reject/{{ $item->id }}">
                    @csrf
                    <x-field name="reason" label="Комментарий" optional/>
                    <button>Отклонить</button>
                </form>
            </article>
        @endforeach
        <h2>Приглашения</h2>
        <x-post to="{{ $path }}/invite">Создать приглашение</x-post>
        @if(session('link'))
            <p>Скопируйте ссылку сейчас — {{ session('link') }}</p>
        @endif
        @foreach(rows('invites')->where('team_id',$team->id)->get() as $invite)
            <p>{{ almaty($invite->created_at) }} — {{ almaty($invite->expires) }}
                · {{ $invite->uses }} из {{ config('ecocity.invite_max_uses') }}</p>
            @if($invite->revoked || now()->gte($invite->expires)
                || $invite->uses >= config('ecocity.invite_max_uses'))
                Недействительно
            @else
                <x-post to="{{ $path }}/revoke/{{ $invite->id }}">Отозвать</x-post>
            @endif
        @endforeach
    @endcan
</x-layout>
