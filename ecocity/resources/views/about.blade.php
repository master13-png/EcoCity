<x-layout title="О компании">
    <div class="grid">
        <section>
            <h1>О компании</h1>
            <p>EcoCity организует экологические акции в Астане.
                Мы хотим, чтобы каждый мог заботиться о своём районе.</p>
            <p>Наши принципы — безопасность, взаимопомощь и бережное отношение к природе.
                Волонтёры замечают, где нужна помощь, и возвращаются следить за результатом.</p>
        </section>
        <img class="photo" src="/images/about-team.jpg" alt="Волонтёры EcoCity">
    </div>
    <h2>Направления работы</h2>
    @php
        $directions = rows('directions')
            ->leftJoin('events',fn($q) => $q->on('direction_id','=','directions.id')
                ->where('status','!=','draft'))
            ->groupBy('directions.id')
            ->selectRaw('directions.*, count(events.id) as total')->get();
    @endphp
    @foreach($directions as $item)
        <p><a href="/events?direction_id={{ $item->id }}">{{ $item->name }} · {{ $item->total }} →</a></p>
    @endforeach
    <x-stats/>
</x-layout>
