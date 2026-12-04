<?php

namespace App\Http\Controllers;

use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->withCount('activeApplications')
            ->where('status', 'published')->orderBy('starts_at')->paginate(9);

        return view('items.index', compact('items'));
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
