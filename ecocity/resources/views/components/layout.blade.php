@props(['title','description'=>null,'image'=>'/images/hero.jpg'])
@php
    $me = auth()->user();
    $description ??= $title.' • Сообщество волонтёров EcoCity в Астане';
    $links = ['/' => 'Главная','about' => 'О компании','events' => 'Мероприятия'];
    if ($me) {
        $links['teams'] = 'Команды';
        if ($team = myTeam()) {
            $links["teams/$team->id"] = 'Моя команда';
        }
        if ($me->admin) {
            $pending = rows('applications')->where('status','pending')->count();
            $links += [
                'users' => 'Пользователи',
                'applications' => "Заявки волонтёров ($pending)",
                'reports' => 'Отчёты',
                'audit' => 'Журнал',
            ];
        }
        $count = rows('notices')->where('user_id',$me->id)->where('seen',false)->count();
        $links['notifications'] = "Уведомления ($count)";
        $links['profile'] = 'Профиль';
    } else {
        $links += [
            'volunteer' => 'Как стать волонтёром',
            'login' => 'Вход',
            'register' => 'Регистрация',
        ];
    }
@endphp
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — EcoCity</title>
    <meta name="description" content="{{ $description }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ url($image) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="stylesheet" href="/site.css">
    <link rel="icon" href="/logo/ecocity-emblem.svg">
</head>
<body>
<a class="skip" href="#main">Перейти к содержимому</a>
<header>
    <div class="wrap row">
        <a class="brand" href="/">
            <img src="/logo/ecocity-emblem.svg" width="46" alt="">EcoCity
        </a>
        <input type="checkbox" id="menu">
        <label for="menu">☰ Меню</label>
        <nav class="row">
            @foreach ($links as $path => $label)
                <a href="/{{ trim($path,'/') }}"
                   class="{{ $path === 'register' ? 'btn' : $path }}"
                   @if(request()->is($path,$path.'/*')) aria-current="page" @endif>
                    {{ $label }}
                </a>
            @endforeach
            @auth
                <x-post to="/logout">Выход</x-post>
            @endauth
        </nav>
    </div>
</header>
<main id="main" class="wrap">
    @if(session('notice'))
        <p role="status">{{ session('notice') }}</p>
    @endif
    @if($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
    @endif
    {{ $slot }}
</main>
<footer>
    <div class="wrap row">
        <strong>© EcoCity {{ date('Y') }}</strong>
        <span>Астана, ул. Кенесары, 15</span>
        <a href="tel:+77172000000">+7 (7172) 00-00-00</a>
        <a href="mailto:hello@ecocity.example">hello@ecocity.example</a>
        <a href="/about">О компании</a>
        <a href="/events">Мероприятия</a>
        <a href="https://t.me/ecocity_example">Telegram</a>
        <a href="https://vk.com/ecocity_example">ВКонтакте</a>
    </div>
</footer>
</body>
</html>
