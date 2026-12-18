<x-layout title="Пользователи">
    <h1>Пользователи</h1>
    <form class="filters">
        <x-field name="q" label="Поиск" :value="request('q')" optional/>
        <x-field name="member" label="Команда" :value="request('member')" optional
                 :options="['yes'=>'В команде','no'=>'Без команды']"/>
        <x-field name="blocked" label="Статус" :value="request('blocked')" optional
                 :options="['yes'=>'Заблокирован','no'=>'Активен']"/>
        <label><input type="checkbox" name="date" @checked(request('date'))> По дате</label>
        <label><input type="checkbox" name="desc" @checked(request('desc'))> По убыванию</label>
        <button>Применить</button>
    </form>
    <a href="/users/export.csv?{{ http_build_query(request()->except('page')) }}">Скачать CSV ↓</a>
    <div class="scroll">
        <table>
            <tr><th>Имя</th><th>Контакты</th><th>Команда</th><th>Статус</th></tr>
            @foreach($items as $user)
                <tr>
                    <td>{{ $user->name }}<br>{{ almaty($user->created_at) }}</td>
                    <td>{{ $user->email }}<br>{{ telephone($user->phone) }}</td>
                    <td>{{ $user->team }} {{ $user->captain_id === $user->id ? 'Капитан' : '' }}</td>
                    <td>
                        @if($user->blocked)
                            Заблокирован · {{ $user->blocked }}
                            <x-post to="/users/{{ $user->id }}/unblock">Разблокировать</x-post>
                        @elseif(!$user->admin)
                            Активен
                            <x-post to="/users/{{ $user->id }}/block" reason>Заблокировать</x-post>
                        @else
                            Администратор
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
    <x-pages :items="$items"/>
</x-layout>
