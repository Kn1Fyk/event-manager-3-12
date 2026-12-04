@extends('layouts.app')

@section('title', 'Адміністративна панель')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Адміністративна панель</h1>
    <div class="grid gap-4 sm:grid-cols-2">
        <a href="{{ route('admin.items.index') }}" class="rounded-lg bg-white p-6 shadow hover:ring-2 hover:ring-blue-300">
            <p class="text-xl font-semibold">Список об’єктів</p>
            <p class="text-slate-600">Створення, редагування, публікація, архівування заходів і перегляд заявок.</p>
        </a>
        @if(Route::has('admin.statistics'))
            <a href="{{ route('admin.statistics') }}" class="rounded-lg bg-white p-6 shadow hover:ring-2 hover:ring-blue-300">
                <p class="text-xl font-semibold">Статистика</p>
                <p class="text-slate-600">Показники, топ-5 заходів, список користувачів.</p>
            </a>
        @endif
    </div>
@endsection
