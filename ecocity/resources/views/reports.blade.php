<x-layout title="Отчёты">
    <h1>Отчёты</h1>
    <form class="filters">
        @include('period')
        <button>Сформировать</button>
    </form>
    <div class="grid">
        @foreach($items as $item)
            <article>
                <h3>{{ $item->name }}</h3>
                <p>Черновики {{ $item->drafts ?? 0 }} · Открыты {{ $item->opened ?? 0 }}
                    · Закрыты {{ $item->closed ?? 0 }}</p>
                <p>Завершены {{ $item->done ?? 0 }} · Отменены {{ $item->cancelled ?? 0 }}</p>
                <p>Команд {{ $item->teams ?? 0 }} · Участников {{ $item->volunteers ?? 0 }}</p>
                <p>Заполняемость {{ $item->occupancy ?? 0 }}% · Явка {{ $item->attendance ?? 0 }}%</p>
            </article>
        @endforeach
    </div>
    <h2>Топ-10 волонтёров</h2>
    <ol>
        @foreach($top as $person)
            <li>{{ $person->name }} · {{ $person->visits }}</li>
        @endforeach
    </ol>
    <h2>По мероприятиям</h2>
    @foreach($events as $event)
        <p><a href="/reports/events/{{ $event->id }}">{{ $event->name }} →</a></p>
    @endforeach
    <x-pages :items="$events"/>
</x-layout>
