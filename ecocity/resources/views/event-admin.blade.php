<h2>Управление</h2>
<a href="{{ $path }}/edit">Редактировать →</a>
@if($event->status === 'draft')
    <x-post to="{{ $path }}/delete">Удалить черновик</x-post>
@endif
@if($allowed = app(App\Lifecycle::class)->allowed($event))
    <form method="post" action="{{ $path }}/status">
        @csrf
        <x-field name="status" label="Новый статус"
                 :options="collect($allowed)->mapWithKeys(fn($s)=>[$s=>App\Phase::from($s)->label()])"/>
        <x-field name="reason" label="Комментарий или причина отмены" optional/>
        <button>Сменить статус</button>
    </form>
@endif
@if($event->status === 'done')
    @php $editable = now()->lte(Carbon\Carbon::parse($event->ends)->addDays(7)); @endphp
    <form method="post" action="{{ $path }}/attendance">
        @csrf
        <h2>Присутствие</h2>
        @foreach($items->where('status','yes') as $item)
            <h3>{{ $item->name }}</h3>
            @foreach($people->get($item->id,collect()) as $person)
                <label>
                    <input type="checkbox" name="present[]" value="{{ $person->id }}"
                           @checked($person->present) @disabled(!$editable)>
                    {{ $person->name }}
                </label>
            @endforeach
        @endforeach
        @if($editable) <button>Сохранить отметки</button> @endif
    </form>
@endif
<h2>История статусов</h2>
@php
    $history = rows('history')->leftJoin('users','user_id','=','users.id')
        ->where('event_id',$event->id)->select('history.*','users.name')->get();
@endphp
@foreach($history as $step)
    <p>{{ almaty($step->created_at) }} · {{ $step->name ?? 'Система' }}
        · {{ App\Phase::from($step->previous)->label() }}
        → {{ App\Phase::from($step->status)->label() }} {{ $step->reason }}</p>
@endforeach
