<x-layout title="Страница не найдена">
    <h1>404 · Страница не найдена</h1>
    @if(request()->is('invite/*')) <p>{{ __('eco.invite') }}</p> @endif
    <a class="btn" href="/">На главную →</a>
</x-layout>
