@extends('layouts.app')

@section('title', 'Каталог')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Каталог</h1>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $item)
            @include('items.card', ['item' => $item])
        @empty
            <p>Опублікованих заходів немає.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
