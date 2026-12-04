<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\{StoreItemRequest, UpdateItemRequest};
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\ValidationException;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->withCount('applications')
            ->latest()->paginate(15);

        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $item = new Item(['status' => 'draft']);
        $categories = Category::orderBy('name')->get();

        return view('admin.items.create', compact('item', 'categories'));
    }

    public function store(StoreItemRequest $request)
    {
        $data = $request->safe()->except(['image']);
        $data['created_by'] = $request->user()->id;
        $path = $request->file('image')?->store('items', 'public');
        $data['image_path'] = $path;
        try {
            Item::create($data);
        } catch (\Throwable $e) {
            if ($path) Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()->route('admin.items.index')->with('success', 'Створено');
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(UpdateItemRequest $request, Item $item)
    {
        $data = $request->safe()->except(['image']);
        $path = $request->file('image')?->store('items', 'public');
        try {
            $old = DB::transaction(function () use ($item, $data, $path) {
                $locked = Item::lockForUpdate()->findOrFail($item->id);
                if ($data['starts_at'] !== $locked->starts_at->format('Y-m-d\TH:i')
                    && \Illuminate\Support\Carbon::parse($data['starts_at'])->lte(now())) {
                    throw ValidationException::withMessages(['starts_at' => 'Дата має бути майбутньою']);
                }
                if ($data['capacity'] < $locked->activeApplications()->count()) {
                    throw ValidationException::withMessages(['capacity' => 'Менше активних заявок']);
                }
                $old = $locked->image_path;
                if ($path) $data['image_path'] = $path;
                $locked->update($data);

                return $old;
            }, 3);
        } catch (\Throwable $e) {
            if ($path) Storage::disk('public')->delete($path);
            throw $e;
        }
        if ($path && $old) Storage::disk('public')->delete($old);

        return redirect()->route('admin.items.index')->with('success', 'Оновлено');
    }

    public function destroy(Item $item)
    {
        [$archived, $path] = DB::transaction(function () use ($item) {
            $locked = Item::lockForUpdate()->findOrFail($item->id);
            if ($locked->applications()->exists()) {
                $locked->update(['status' => 'archived']);

                return [true, null];
            }
            $path = $locked->image_path;
            $locked->delete();

            return [false, $path];
        }, 3);
        if ($path) Storage::disk('public')->delete($path);

        return redirect()->route('admin.items.index')->with('success',
            $archived ? 'Об’єкт архівовано' : 'Об’єкт видалено');
    }
}
