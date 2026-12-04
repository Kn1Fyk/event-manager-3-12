@extends('layouts.app')

@section('title', 'Список об’єктів')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Список об’єктів</h1>
        <a href="{{ route('admin.items.create') }}" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">+ Створити</a>
    </div>
    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100">
            <tr>
                <th class="p-2">Назва</th><th class="p-2">Категорія</th><th class="p-2">Статус</th>
                <th class="p-2">Початок</th><th class="p-2">Завершення</th><th class="p-2">Місць</th>
                <th class="p-2">Заявок</th><th class="p-2">Дії</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as $item)
                <tr class="border-t border-slate-200">
                    <td class="p-2 font-medium">{{ $item->title }}</td>
                    <td class="p-2">{{ $item->category->name }}</td>
                    <td class="p-2">{{ $item->status }}</td>
                    <td class="p-2 whitespace-nowrap">{{ $item->starts_at->format('d.m.Y H:i') }}</td>
                    <td class="p-2 whitespace-nowrap">{{ $item->ends_at->format('d.m.Y H:i') }}</td>
                    <td class="p-2">{{ $item->capacity }}</td>
                    <td class="p-2">{{ $item->applications_count }}</td>
                    <td class="p-2">
                        <div class="flex flex-wrap items-center gap-3">
                            <a class="text-blue-700 hover:underline" href="{{ route('admin.items.edit', $item) }}">Редагувати</a>
                            @if(Route::has('admin.items.applications'))
                                <a class="text-blue-700 hover:underline" href="{{ route('admin.items.applications', $item) }}">Заявки</a>
                            @endif
                            <form method="POST" action="{{ route('admin.items.destroy', $item) }}"
                                  data-confirm="Видалити або архівувати цей об'єкт?">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-700 hover:underline">Видалити</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
