<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $applications = $user->applications()->with('item')->latest()->paginate(15);

        return view('profile.index', compact('user', 'applications'));
    }
}
