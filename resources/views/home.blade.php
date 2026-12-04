@extends('layouts.app')

@section('title', 'EventManager — головна')

@section('content')
    <section class="mb-6 rounded-lg bg-white p-6 shadow">
        <h1 class="text-3xl font-bold">EventManager</h1>
        <p class="mt-2 max-w-3xl text-slate-600">
            Система публікації навчальних заходів і реєстрації учасників. Адміністратор створює та публікує
            конференції, тренінги й змагання, а зареєстровані користувачі подають заявки на участь
            з урахуванням кількості вільних місць.
        </p>
        <a href="{{ route('items.index') }}" class="mt-4 inline-block rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">
            Перейти до каталогу
        </a>
    </section>

    <h2 class="mb-3 text-2xl font-bold">Найближчі заходи</h2>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $item)
            @include('items.card', ['item' => $item])
        @empty
            <p class="col-span-full">Найближчих заходів поки немає.</p>
        @endforelse
    </div>
@endsection
