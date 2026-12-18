<x-layout title="Заявки волонтёров">
    <h1>Заявки волонтёров</h1>
    <form class="filters">
        <x-field name="q" label="Имя или почта" :value="request('q')" optional/>
        <x-field name="status" label="Статус" :value="request('status','pending')"
                 :options="['pending'=>'На рассмотрении','yes'=>'Одобрена','no'=>'Отклонена']"/>
        <button>Найти</button>
    </form>
    @foreach($items as $item)
        <article>
            <h2>№{{ $item->id }} · {{ $item->name }}</h2>
            <p>{{ $item->email }} · {{ telephone($item->phone) }} · {{ $item->team }}</p>
            <p>{{ implode(', ',json_decode($item->times)) }}</p>
            <p class="text">{{ $item->comment }} {{ $item->reason }}</p>
            @if($item->status === 'pending')
                <form method="post" action="/applications/{{ $item->id }}" class="row">
                    @csrf
                    <button name="decision" value="yes">Одобрить</button>
                    <x-field name="reason" label="Причина отказа (от 10 символов)" optional/>
                    <button name="decision" value="no">Отклонить</button>
                </form>
            @endif
        </article>
    @endforeach
    <x-pages :items="$items"/>
</x-layout>
