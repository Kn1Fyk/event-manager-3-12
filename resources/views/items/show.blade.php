@extends('layouts.app')

@section('title', $item['title'])

@section('content')
    <article class="rounded bg-white p-6 shadow">
        <h1 class="text-2xl font-bold">{{ $item['title'] }}</h1>
        <p class="mt-2">{{ $item['description'] }}</p>
        <a class="mt-4 inline-block text-blue-700" href="{{ route('items.index') }}">← До каталогу</a>
    </article>
@endsection
