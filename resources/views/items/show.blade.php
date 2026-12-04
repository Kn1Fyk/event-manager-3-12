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
            <div class="mt-4">
                @guest
                    <a class="inline-block rounded bg-blue-700 px-4 py-2 text-white" href="{{ route('login') }}">Увійти, щоб подати заявку</a>
                @else
                    @if($ownActive)
                        <p class="mb-2 text-green-800">Ваша заявка активна.</p>
                        <form method="POST" action="{{ route('applications.destroy', $item) }}">
                            @csrf @method('DELETE')
                            <button class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-800">Скасувати заявку</button>
                        </form>
                    @elseif($item->starts_at->isFuture() && $item->available_places > 0)
                        <form method="POST" action="{{ route('applications.store', $item) }}">
                            @csrf
                            <button class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Подати заявку</button>
                        </form>
                    @else
                        <p class="rounded bg-amber-50 p-3 text-amber-900">Подання заявок закрито або немає вільних місць.</p>
                    @endif
                @endguest
            </div>
            <a class="mt-4 inline-block text-blue-700" href="{{ route('items.index') }}">← До каталогу</a>
        </div>
    </article>
@endsection
