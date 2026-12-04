@php($input = 'mt-1 block w-full rounded border border-slate-300 p-2')
<label class="block">Назва <input name="title" required maxlength="150" class="{{ $input }}"
    value="{{ old('title', $item->title) }}"></label>
@error('title') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

<label class="block">Опис <textarea name="description" required rows="4" class="{{ $input }}">{{ old('description', $item->description) }}</textarea></label>
@error('description') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

<label class="block">Категорія <select name="category_id" required class="{{ $input }}">
    @foreach($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>{{ $category->name }}</option>
    @endforeach
</select></label>
@error('category_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

<div class="grid gap-4 md:grid-cols-3">
    <div>
        <label class="block">Початок <input type="datetime-local" name="starts_at" required class="{{ $input }}"
            value="{{ old('starts_at', $item->starts_at?->format('Y-m-d\TH:i')) }}"></label>
        @error('starts_at') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block">Завершення <input type="datetime-local" name="ends_at" required class="{{ $input }}"
            value="{{ old('ends_at', $item->ends_at?->format('Y-m-d\TH:i')) }}"></label>
        @error('ends_at') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block">Місць <input type="number" name="capacity" min="1" max="10000" required class="{{ $input }}"
            value="{{ old('capacity', $item->capacity ?? 20) }}"></label>
        @error('capacity') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<label class="block">Статус <select name="status" class="{{ $input }}">
    @foreach(['draft', 'published', 'archived'] as $status)
        <option value="{{ $status }}" @selected(old('status', $item->status) === $status)>{{ $status }}</option>
    @endforeach
</select></label>
@error('status') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

<label class="block">Зображення <input type="file" name="image" class="mt-1 block w-full max-w-full text-sm file:mr-3 file:rounded file:border-0 file:bg-slate-200 file:px-3 file:py-2"
    accept="image/jpeg,image/png,image/webp"></label>
@error('image') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
@if($item->image_path)
    <img class="w-40 rounded" src="{{ asset('storage/'.$item->image_path) }}" alt="Поточне зображення">
@endif
