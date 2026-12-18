@php
    $title = match(request()->path()) {
        'login' => 'Вход',
        'register' => 'Регистрация',
        'profile' => 'Мой профиль',
        default => 'Смена пароля',
    };
    $user = auth()->user();
@endphp
<x-layout :title="$title">
    <section class="panel">
        <h1>{{ $title }}</h1>
        <form method="post">
            @csrf
            @if(request()->is('profile','register'))
                @include('contacts')
            @elseif(request()->is('login'))
                <x-field name="email" type="email" label="Электронная почта"/>
            @else
                <x-field name="current_password" type="password" label="Текущий пароль"/>
            @endif
            @unless(request()->is('profile'))
                <x-field name="password" type="password" label="Пароль"/>
                @if(request()->is('login'))
                    <label><input type="checkbox" name="remember"> Запомнить меня</label>
                    <p><a href="/register">Создать аккаунт →</a></p>
                @else
                    <p>От 8 символов, включая букву и цифру.</p>
                    <x-field name="password_confirmation" type="password" label="Повторите пароль"/>
                @endif
            @endunless
            <button>{{ $user ? 'Сохранить' : $title }}</button>
        </form>
        @isset($events)
            <a href="/profile/password">Сменить пароль →</a>
            <p>Дата регистрации {{ almaty($user->created_at) }}</p>
            @if($team = myTeam())
                <a href="/teams/{{ $team->id }}">{{ $team->name }}</a>
                {{ $team->captain_id === $user->id ? 'Капитан' : 'Участник' }}
            @endif
            @if($preferences)
                <p>{{ implode(', ',json_decode($preferences->times)) }}</p>
                <p>{{ recordOf('directions',$preferences->direction_id)->name }}</p>
            @endif
            <h2>Мои мероприятия</h2>
            @forelse($events as $event)
                <p>
                    <a href="/events/{{ $event->id }}">{{ $event->name }}</a>
                    {{ almaty($event->starts) }}
                    @if($event->status === 'done')
                        {{ $event->present ? 'Присутствовал' : 'Отсутствовал' }}
                    @endif
                </p>
            @empty
                <a href="/events">Выбрать мероприятие →</a>
            @endforelse
        @endisset
    </section>
</x-layout>
