<x-layout :title="$event->name">
    <h1>{{ $event->name }}</h1>
    @include('cards',['events'=>[$event]])
    <p class="text">{{ $event->description }}</p>
</x-layout>
