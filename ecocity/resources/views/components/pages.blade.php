@props(['items'])
@if($items->hasPages())
    <nav class="row">
        @if($items->previousPageUrl())
            <a href="{{ $items->previousPageUrl() }}">← Назад</a>
        @endif
        {{ $items->currentPage() }} из {{ $items->lastPage() }}
        @if($items->nextPageUrl())
            <a href="{{ $items->nextPageUrl() }}">Далее →</a>
        @endif
    </nav>
@endif
