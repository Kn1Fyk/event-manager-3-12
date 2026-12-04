@extends('layouts.app')

@section('title', $item->title)

@section('content')
    <article class="grid gap-6 rounded-lg bg-white p-6 shadow md:grid-cols-2">
        <img class="h-64 w-full rounded object-cover" alt="{{ $item->title }}"
             src="{{ $item->image_path ? asset('storage/'.$item->image_path) : asset('images/placeholder.png') }}">
        <div>
            <p class="text-sm font-medium text-sky-700">{{ $item->category->name }}</p>
            <h1 class="text-2xl font-bold">{{ $item->title }}</h1>
            <p class="mt-2 whitespace-pre-line text-slate-700">{{ $item->description }}</p>
            <dl class="mt-4 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
                <dt class="text-slate-500">Початок</dt><dd>{{ $item->starts_at->format('d.m.Y H:i') }}</dd>
                <dt class="text-slate-500">Завершення</dt><dd>{{ $item->ends_at->format('d.m.Y H:i') }}</dd>
                <dt class="text-slate-500">Місткість</dt><dd>{{ $item->capacity }}</dd>
                <dt class="text-slate-500">Активних заявок</dt><dd>{{ $item->active_applications_count }}</dd>
                <dt class="text-slate-500">Вільних місць</dt><dd class="font-semibold">{{ $item->available_places }}</dd>
            </dl>
            <a class="mt-4 inline-block text-blue-700" href="{{ route('items.index') }}">← До каталогу</a>
        </div>
    </article>
@endsection
