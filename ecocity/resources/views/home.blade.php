<x-layout title="Экологические акции Астаны">
    <section class="hero">
        <div>
            <b>● &nbsp; Волонтёрское движение Астаны</b>
            <h1>Чистый город<br>начинается<br><em>с нас</em></h1>
            <p>Объединяем соседей, чтобы убирать парки, очищать берега и сажать деревья.</p>
            @guest
                <a class="btn" href="/volunteer">Стать волонтёром &nbsp; ↗</a>
            @else
                @if(myTeam())
                    <a class="btn" href="/events/{{ $next }}">Мероприятия команды →</a>
                @else
                    <a class="btn" href="/teams">Найти команду →</a>
                @endif
            @endguest
        </div>
    </section>
    <div class="heading row">
        <h2>Ближайшие мероприятия</h2>
        <a href="/events">Все мероприятия &nbsp; →</a>
    </div>
    @include('cards')
    <h2>Заботимся о городе вместе</h2>
    <p>Наша цель — вернуть жителям чистые дворы, зелёные парки и безопасные берега.</p>
    <div class="grid">
        @foreach(['team'=>'Знакомьтесь с соседями','sprout'=>'Учитесь ухаживать за деревьями',
                  'recycle'=>'Осваивайте раздельный сбор'] as $icon => $text)
            <article>
                <img src="/icons/{{ $icon }}.svg" width="48" alt="">
                <h3>{{ $text }}</h3>
            </article>
        @endforeach
    </div>
    <x-stats/>
    @guest
        <a class="btn" href="/volunteer">Стать волонтёром →</a>
    @endguest
</x-layout>
