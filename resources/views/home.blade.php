@extends('layouts.app')

@section('title', 'EventManager — головна')

@section('content')
    <section class="mb-6 rounded-lg bg-white p-6 shadow">
        <h1 class="text-3xl font-bold">EventManager</h1>
        <p class="mt-2 text-slate-600">Тимчасова головна сторінка (етап 3): дані передаються масивом із контролера.</p>
    </section>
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
