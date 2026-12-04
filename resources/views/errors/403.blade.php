@extends('layouts.app')

@section('title', '403 — доступ заборонено')

@section('content')
    <section class="mx-auto max-w-xl rounded-lg bg-white p-8 text-center shadow">
        <p class="text-6xl font-bold text-slate-300">403</p>
        <h1 class="mt-2 text-2xl font-bold">Доступ заборонено</h1>
        <p class="mt-2 text-slate-600">Ця сторінка доступна лише адміністратору.</p>
        <a class="mt-4 inline-block rounded bg-blue-700 px-4 py-2 text-white" href="{{ route('home') }}">На головну</a>
    </section>
@endsection
