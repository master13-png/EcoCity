<x-layout :title="'Отчёт — '.$event->name">
    <h1>{{ $event->name }}</h1>
    <p>Команд {{ $items->unique('team')->count() }} · Участников {{ $items->count() }}
        · Присутствовали {{ $items->sum('present') }}</p>
    <a href="/reports/events/{{ $event->id }}.csv">Скачать CSV ↓</a>
    @foreach($items->groupBy('team') as $team => $people)
        <h2>{{ $team }}</h2>
        @foreach($people as $person)
            <p>{{ $person->name }} · {{ is_null($person->present)
                ? 'Без отметки' : ($person->present ? 'Присутствовал' : 'Отсутствовал') }}</p>
        @endforeach
    @endforeach
</x-layout>
