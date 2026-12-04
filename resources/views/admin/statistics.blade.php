@extends('layouts.app')

@section('title', 'Статистика')

@section('content')
    <h1 class="text-2xl font-bold">Статистика</h1>
    <div class="my-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($stats as $label => $value)
            <div class="rounded bg-white p-4 shadow">
                <p class="text-slate-600">{{ $label }}</p><p class="text-3xl font-bold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="text-xl font-bold">Топ-5 об’єктів</h2>
    <div class="my-3 overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100"><tr><th class="p-2">Назва</th><th class="p-2">Статус</th><th class="p-2">Активні заявки</th></tr></thead>
            <tbody>@foreach($top as $item)
                <tr class="border-t border-slate-200"><td class="p-2">{{ $item->title }}</td><td class="p-2">{{ $item->status }}</td>
                    <td class="p-2">{{ $item->active_applications_count }}</td></tr>
            @endforeach</tbody>
        </table>
    </div>

    <h2 class="mt-4 text-xl font-bold">Користувачі</h2>
    <div class="my-3 overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100"><tr><th class="p-2">Ім’я</th><th class="p-2">Email</th><th class="p-2">Роль</th></tr></thead>
            <tbody>@foreach($users as $user)
                <tr class="border-t border-slate-200"><td class="p-2">{{ $user->name }}</td><td class="p-2">{{ $user->email }}</td><td class="p-2">{{ $user->role }}</td></tr>
            @endforeach</tbody>
        </table>
    </div>
    {{ $users->links() }}
@endsection
