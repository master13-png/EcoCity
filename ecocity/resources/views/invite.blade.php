<x-layout title="Приглашение в команду">
    <section class="panel">
        <h1>{{ $team->name }}</h1>
        <p class="text">{{ $team->description }}</p>
        <p>Капитан — {{ recordOf('users',$team->captain_id)->name }}</p>
        <p>Участников — {{ roster($team->id)->count() }}</p>
        @guest
            <a href="/login">Войти</a> или <a href="/register">зарегистрироваться</a>
        @else
            <x-post :to="url()->current()">Вступить в команду</x-post>
        @endguest
    </section>
</x-layout>
