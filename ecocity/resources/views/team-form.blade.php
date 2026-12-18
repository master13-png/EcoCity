<x-layout title="Настройки команды">
    <form class="panel" method="post">
        @csrf
        <h1>{{ $team ? 'Изменить команду' : 'Новая команда' }}</h1>
        <x-field name="name" label="Название" :value="$team?->name"/>
        <x-field name="description" label="Описание" type="textarea"
                 :value="$team?->description" optional/>
        <button>Сохранить</button>
    </form>
</x-layout>
