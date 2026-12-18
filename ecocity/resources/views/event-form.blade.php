<x-layout title="Редактор мероприятия">
    <form class="panel" method="post" enctype="multipart/form-data">
        @csrf
        <h1>{{ $event ? 'Изменить мероприятие' : 'Новое мероприятие' }}</h1>
        <input type="hidden" name="version" value="{{ $event->version ?? 0 }}">
        <x-field name="name" label="Название" :value="$event?->name"/>
        <x-field name="direction_id" label="Направление" :value="$event?->direction_id"
                 :options="rows('directions')->pluck('name','id')"/>
        <x-field name="description" type="textarea" label="Описание (от 50 символов)"
                 :value="$event?->description"/>
        <x-field name="address" label="Место встречи" :value="$event?->address"/>
        <x-field name="capacity" type="number" label="Лимит участников" :value="$event?->capacity"/>
        <p>Укажите местное время Астаны</p>
        @foreach(['starts'=>'Начало','ends'=>'Окончание','opens'=>'Старт регистрации',
                  'closes'=>'Конец регистрации'] as $key => $label)
            <x-field :name="$key" :label="$label" type="datetime-local"
                     :value="$event ? almaty($event->$key,'Y-m-d\TH:i') : ''"/>
        @endforeach
        <x-field type="file" name="image" label="JPEG, PNG, WebP · от 800×450 до 2 МБ" optional/>
        <label><input type="checkbox" name="remove"> Удалить изображение</label>
        <button>Сохранить</button>
    </form>
</x-layout>
