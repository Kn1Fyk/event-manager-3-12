@extends('layouts.app')

@section('title', 'Каталог')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Каталог</h1>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach($items as $item)
            <article class="rounded bg-white p-4 shadow">
                <h2 class="text-xl font-bold">{{ $item['title'] }}</h2>
                <p class="text-slate-600">{{ $item['description'] }}</p>
                <a class="text-blue-700" href="{{ route('items.show', $item['id']) }}">Детальніше</a>
            </article>
        @endforeach
    </div>
@endsection
