<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EventManager')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
<header class="bg-slate-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 p-4">
        <a href="{{ route('home') }}" class="text-lg font-bold tracking-wide">EventManager</a>
        <button type="button" class="rounded border border-slate-600 px-3 py-1 md:hidden"
                data-menu-toggle="main-nav" aria-controls="main-nav" aria-expanded="false">Меню</button>
        <nav id="main-nav" class="hidden w-full flex-col gap-3 md:flex md:w-auto md:flex-row md:items-center md:gap-5">
            <a href="{{ route('items.index') }}" class="hover:text-sky-300">Каталог</a>
            @guest
                <a href="{{ route('login') }}" class="hover:text-sky-300">Вхід</a>
                <a href="{{ route('register') }}" class="hover:text-sky-300">Реєстрація</a>
            @else
                @if(Route::has('profile'))
                    <a href="{{ route('profile') }}" class="hover:text-sky-300">Кабінет</a>
                @endif
                @can('admin') <a href="{{ route('admin.index') }}" class="hover:text-sky-300">Адмінка</a> @endcan
                <span class="text-sm text-slate-400">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf <button class="rounded border border-slate-600 px-3 py-1 hover:bg-slate-800">Вийти</button>
                </form>
            @endguest
        </nav>
    </div>
</header>
<main class="mx-auto max-w-6xl p-4">
    @if(session('success'))
        <p class="mb-4 rounded bg-green-100 p-3 text-green-900">{{ session('success') }}</p>
    @endif
    @if($errors->any())
        <p class="mb-4 rounded bg-red-50 p-3 text-red-700">{{ $errors->first() }}</p>
    @endif
    @yield('content')
</main>
</body>
</html>
