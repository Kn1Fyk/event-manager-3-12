<article class="flex flex-col rounded-lg bg-white p-4 shadow">
    <img class="h-40 w-full rounded object-cover" alt="{{ $item->title }}"
         src="{{ $item->image_path ? asset('storage/'.$item->image_path)
                                    : asset('images/placeholder.png') }}">
    <h2 class="mt-2 text-xl font-bold">{{ $item->title }}</h2>
    <p class="text-sm font-medium text-sky-700">{{ $item->category->name }}</p>
    <p class="mt-1 text-slate-600">{{ Str::limit($item->description, 120) }}</p>
    <p class="mt-2 text-sm">Початок: {{ $item->starts_at->format('d.m.Y H:i') }}</p>
    <p class="text-sm">Вільних місць: <span class="font-semibold">{{ $item->available_places }}</span></p>
    <a class="mt-auto pt-2 text-blue-700 hover:underline" href="{{ route('items.show', $item) }}">Детальніше</a>
</article>
