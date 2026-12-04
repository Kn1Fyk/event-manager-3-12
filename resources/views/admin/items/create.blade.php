@extends('layouts.app')

@section('title', 'Створення об’єкта')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Створення об’єкта</h1>
    <form method="POST" action="{{ route('admin.items.store') }}"
          enctype="multipart/form-data" class="space-y-4 rounded-lg bg-white p-6 shadow">
        @csrf
        @include('admin.items.form')
        <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Створити</button>
    </form>
@endsection
