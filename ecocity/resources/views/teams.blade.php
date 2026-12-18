<x-layout title="Команды">
    <h1>Команды</h1>
    @if(!myTeam() && !auth()->user()->admin)
        <a class="btn" href="/teams/new">Создать команду →</a>
    @endif
    <form class="filters">
        <x-field name="q" label="Название" :value="request('q')" optional/>
        <label><input type="checkbox" name="free" @checked(request('free'))> Есть места</label>
        <label><input type="checkbox" name="size" @checked(request('size'))> По размеру</label>
        @can('admin')
            <label><input type="checkbox" name="all" @checked(request('all'))> С архивом</label>
        @endcan
        <button>Найти</button>
    </form>
    <div class="grid">
        @foreach($items as $team)
            <article>
                <b>{{ $team->size }} участников · {{ $team->confirmed }} мероприятий</b>
                <h2>{{ $team->name }}</h2>
                <p>Капитан — {{ $team->captain ?? 'команда расформирована' }}</p>
                <a href="/teams/{{ $team->id }}">О команде →</a>
            </article>
        @endforeach
    </div>
    <x-pages :items="$items"/>
</x-layout>
