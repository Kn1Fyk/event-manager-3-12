@extends('layouts.app')

@section('title', 'Каталог')

@section('content')
    @php($input = 'mt-1 w-full rounded border border-slate-300 bg-white p-2')
    <h1 class="text-2xl font-bold">Каталог</h1>
    <form method="GET" action="{{ route('items.index') }}"
          class="my-4 grid items-end gap-3 rounded-lg bg-white p-4 shadow md:grid-cols-2 lg:grid-cols-[2fr_1.4fr_1fr_1fr_auto]">
        <label>Назва <input class="{{ $input }}" name="q"
            value="{{ request('q') }}" placeholder="Пошук"></label>
        <label>Категорія <select name="category" class="{{ $input }}">
            <option value="">Усі категорії</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select></label>
        <label>Від <input type="date" name="from" value="{{ request('from') }}" class="{{ $input }}"></label>
        <label>До <input type="date" name="to" value="{{ request('to') }}" class="{{ $input }}"></label>
        <div class="flex items-center gap-3">
            <button class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Застосувати</button>
            <a href="{{ route('items.index') }}" class="text-blue-700 hover:underline">Скинути</a>
        </div>
    </form>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $item)
            @include('items.card', ['item' => $item])
        @empty
            <p class="col-span-full rounded bg-white p-4 shadow">За заданими параметрами нічого не знайдено.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
