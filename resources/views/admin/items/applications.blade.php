@extends('layouts.app')

@section('title', 'Заявки: '.$item->title)

@section('content')
    <h1 class="text-2xl font-bold">Заявки на об’єкт</h1>
    <p class="mb-4 text-slate-600">{{ $item->title }} ({{ $item->status }}, місткість {{ $item->capacity }})</p>
    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100"><tr><th class="p-2">Ім’я</th><th class="p-2">Дата подання</th><th class="p-2">Статус</th></tr></thead>
            <tbody>
            @forelse($applications as $application)
                <tr class="border-t border-slate-200"><td class="p-2">{{ $application->user->name }}</td>
                    <td class="p-2">{{ $application->created_at->format('d.m.Y H:i') }}</td>
                    <td class="p-2">{{ $application->status }}</td></tr>
            @empty
                <tr><td colspan="3" class="p-2">Заявок немає.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $applications->links() }}</div>
    <a href="{{ route('admin.items.index') }}" class="mt-4 inline-block text-blue-700">← До списку об’єктів</a>
@endsection
