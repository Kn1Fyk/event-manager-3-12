<?php

namespace App\Http\Controllers;

use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->withCount('activeApplications')
            ->where('status', 'published')->where('starts_at', '>', now())
            ->orderBy('starts_at')->limit(3)->get();

        return view('home', compact('items'));
    }
}
