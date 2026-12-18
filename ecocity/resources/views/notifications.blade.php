<x-layout title="Уведомления">
    <h1>Уведомления</h1>
    <x-post to="/notifications">Прочитать все</x-post>
    @php
        $items = pageList(rows('notices')->where('user_id',auth()->id())->latest('id'));
    @endphp
    @forelse($items as $item)
        <article>
            <b>{{ almaty($item->created_at) }} · {{ $item->seen ? 'Прочитано' : 'Новое' }}</b>
            <p>{{ $item->message }}</p>
            @unless($item->seen)
                <x-post to="/notifications/{{ $item->id }}">Прочитать</x-post>
            @endunless
        </article>
    @empty
        <p>Уведомлений пока нет.</p>
    @endforelse
    <x-pages :items="$items"/>
</x-layout>
