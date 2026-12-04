@extends('layouts.app')

@section('title', 'Вхід')

@section('content')
    @php($input = 'mt-1 block w-full rounded border border-slate-300 p-2')
    <div class="mx-auto max-w-md rounded-lg bg-white p-6 shadow">
        <h1 class="mb-4 text-2xl font-bold">Вхід</h1>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <label class="block">Email <input type="email" name="email" value="{{ old('email') }}" required class="{{ $input }}"></label>
            <label class="block">Пароль <input type="password" name="password" required class="{{ $input }}"></label>
            <button type="submit" class="w-full rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Увійти</button>
        </form>
        <p class="mt-4 text-sm text-slate-600">Немає облікового запису? <a class="text-blue-700" href="{{ route('register') }}">Зареєструватися</a></p>
    </div>
@endsection
