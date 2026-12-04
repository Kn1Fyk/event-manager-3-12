@extends('layouts.app')

@section('title', 'Редагування: '.$item->title)

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Редагування: {{ $item->title }}</h1>
    <form method="POST" action="{{ route('admin.items.update', $item) }}"
          enctype="multipart/form-data" class="space-y-4 rounded-lg bg-white p-6 shadow">
        @csrf @method('PUT')
        @include('admin.items.form')
        <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Зберегти</button>
    </form>
@endsection
