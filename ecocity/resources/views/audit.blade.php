<x-layout title="Журнал аудита">
    <h1>Журнал аудита</h1>
    <form class="filters">
        @foreach(['user_id'=>'ID пользователя','action'=>'Действие','object'=>'Объект'] as $key=>$label)
            <x-field :name="$key" :label="$label" :value="request($key)" optional/>
        @endforeach
        @include('period')
        <button>Найти</button>
    </form>
    @foreach($items as $entry)
        <article>
            <b>{{ almaty($entry->created_at) }} · {{ $entry->name ?? 'Система' }} · {{ $entry->ip }}</b>
            <p>{{ $entry->action }} · {{ $entry->object }} №{{ $entry->target }}</p>
            <code>{{ $entry->changes }}</code>
        </article>
    @endforeach
    <x-pages :items="$items"/>
</x-layout>
