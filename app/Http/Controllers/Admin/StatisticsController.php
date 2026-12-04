<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Item, User, Application};

class StatisticsController extends Controller
{
    public function index()
    {
        $stats = [
            'Усі об’єкти' => Item::count(),
            'Опубліковані' => Item::where('status', 'published')->count(),
            'Користувачі' => User::count(),
            'Активні заявки' => Application::where('status', 'active')->count(),
        ];
        $top = Item::withCount('activeApplications')
            ->orderByDesc('active_applications_count')->orderBy('id')->limit(5)->get();
        $users = User::select('id', 'name', 'email', 'role')->orderBy('id')->paginate(15);

        return view('admin.statistics', compact('stats', 'top', 'users'));
    }

    public function itemApplications(Item $item)
    {
        $applications = $item->applications()->with('user')->latest()->paginate(15);

        return view('admin.items.applications', compact('item', 'applications'));
    }
}
