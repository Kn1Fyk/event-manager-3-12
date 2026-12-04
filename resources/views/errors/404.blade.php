@extends('layouts.app')

@section('title', '404 — сторінку не знайдено')

@section('content')
    <section class="mx-auto max-w-xl rounded-lg bg-white p-8 text-center shadow">
        <p class="text-6xl font-bold text-slate-300">404</p>
        <h1 class="mt-2 text-2xl font-bold">Сторінку не знайдено</h1>
        <p class="mt-2 text-slate-600">Запис не існує, ще не опублікований або перенесений до архіву.</p>
        <a class="mt-4 inline-block rounded bg-blue-700 px-4 py-2 text-white" href="{{ route('items.index') }}">До каталогу</a>
    </section>
@endsection
