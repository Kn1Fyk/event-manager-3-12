@extends('layouts.app')

@section('title', 'Особистий кабінет')

@section('content')
    <h1 class="text-2xl font-bold">Особистий кабінет</h1>
    <p class="mb-4 text-slate-600">{{ $user->name }} — {{ $user->email }}</p>
    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100">
            <tr><th class="p-2">Об’єкт</th><th class="p-2">Дата подання</th><th class="p-2">Статус</th><th class="p-2">Дія</th></tr>
            </thead>
            <tbody>
            @forelse($applications as $application)
                <tr class="border-t border-slate-200">
                    <td class="p-2">
                        @if($application->item->status === 'published')
                            <a class="text-blue-700 hover:underline" href="{{ route('items.show', $application->item) }}">{{ $application->item->title }}</a>
                        @else
                            {{ $application->item->title }} <span class="text-slate-500">({{ $application->item->status }})</span>
                        @endif
                    </td>
                    <td class="p-2 whitespace-nowrap">{{ $application->created_at->format('d.m.Y H:i') }}</td>
                    <td class="p-2">{{ $application->status }}</td>
                    <td class="p-2">
                        @if($application->status === 'active')
                            <form method="POST" action="{{ route('applications.destroy', $application->item) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-700 hover:underline">Скасувати</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-2">Заявок поки немає.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $applications->links() }}</div>
@endsection
