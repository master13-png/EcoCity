<x-layout title="Экологические мероприятия">
    <h1>Экологические мероприятия</h1>
    <p>Выберите место и время для участия со своей командой.</p>
    @can('admin')
        <a class="btn" href="/events/new">Создать мероприятие</a>
    @endcan
    <form class="filters">
        <x-field name="q" label="Название или адрес" :value="request('q')" optional/>
        <x-field name="direction_id" label="Направление" :value="request('direction_id')"
                 :options="rows('directions')->pluck('name','id')" optional/>
        <x-field name="status" label="Статус" :value="request('status')"
                 :options="collect(App\Phase::cases())->mapWithKeys(fn($s)=>[$s->value=>$s->label()])"
                 optional/>
        @include('period')
        <label><input type="checkbox" name="free" @checked(request('free'))> Есть места</label>
        <label><input type="checkbox" name="sort" value="free"
                      @checked(request('sort'))> По местам</label>
        <button>Найти</button>
    </form>
    @include('cards')
    <x-pages :items="$events"/>
</x-layout>
