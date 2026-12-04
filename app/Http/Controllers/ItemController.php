<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d',
                ...($request->filled('from') ? ['after_or_equal:from'] : [])],
        ]);
        if ($validator->fails()) {
            return redirect()->route('items.index')->withErrors($validator);
        }
        $filters = $validator->validated();

        $query = Item::with('category')->withCount('activeApplications')
            ->where('status', 'published');
        if (isset($filters['q']) && $filters['q'] !== '')
            $query->where('title', 'like', '%'.$filters['q'].'%');
        if (!empty($filters['category']))
            $query->where('category_id', $filters['category']);
        if (!empty($filters['from']))
            $query->whereDate('starts_at', '>=', $filters['from']);
        if (!empty($filters['to']))
            $query->whereDate('starts_at', '<=', $filters['to']);

        $items = $query->orderBy('starts_at')->orderBy('id')->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'categories'));
    }

    public function show(Item $item)
    {
        abort_unless($item->status === 'published', 404);
        $item->load('category')->loadCount('activeApplications');
        $ownActive = auth()->check() && $item->activeApplications()
            ->where('user_id', auth()->id())->exists();

        return view('items.show', compact('item', 'ownActive'));
    }
}
