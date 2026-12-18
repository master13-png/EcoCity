<x-layout title="Как стать волонтёром">
    <h1>Как стать волонтёром</h1>
    <div class="grid">
        <section>
            <img class="photo" src="/images/volunteer.jpg" alt="Волонтёры за работой">
            <ol>
                <li>Узнайте <a href="/about">о работе EcoCity</a>.</li>
                <li>Подайте заявку или <a href="/register">зарегистрируйтесь</a>.</li>
                <li>Соберите команду или вступите в существующую.</li>
                <li>Выберите мероприятие.</li>
                <li>Присоединяйтесь к акции вместе с командой.</li>
            </ol>
        </section>
        @auth
            <p>Вы уже участник сообщества. <a href="/teams">Команды →</a></p>
        @else
            <article>
                <h2>Заявка волонтёра</h2>
                <a href="/login">Уже есть аккаунт? Войти →</a>
                <form method="post">
                    @csrf
                    <input hidden name="website" tabindex="-1" autocomplete="off">
                    @include('contacts')
                    <fieldset>
                        <legend>Формат участия</legend>
                        @foreach(['solo'=>'Индивидуальное участие',
                                  'team'=>'Участие в составе команды'] as $id => $text)
                            <label>
                                <input type="radio" name="format" value="{{ $id }}"
                                       @checked(old('format') === $id) required>
                                {{ $text }}
                            </label>
                        @endforeach
                        <x-field name="team" label="Название команды для групповой заявки" optional/>
                    </fieldset>
                    <x-field name="direction_id" label="Направление"
                             :options="rows('directions')->pluck('name','id')"/>
                    <fieldset>
                        <legend>Удобное время · минимум один вариант</legend>
                        @foreach(['Будние дни утром','Будние дни вечером','Выходные дни'] as $time)
                            <label>
                                <input type="checkbox" name="times[]" value="{{ $time }}"
                                       @checked(in_array($time,(array)old('times',[])))>
                                {{ $time }}
                            </label>
                        @endforeach
                        @error('times') <small>{{ $message }}</small> @enderror
                    </fieldset>
                    <x-field name="comment" label="Комментарий" type="textarea" optional/>
                    <label>
                        <input type="checkbox" name="consent" @checked(old('consent')) required>
                        Согласен на обработку персональных данных
                    </label>
                    <button>Отправить заявку →</button>
                </form>
            </article>
        @endauth
    </div>
</x-layout>
