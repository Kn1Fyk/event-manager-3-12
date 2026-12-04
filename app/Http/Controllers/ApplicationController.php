<?php

namespace App\Http\Controllers;

use App\Models\{Item, Application};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    public function store(Request $request, Item $item)
    {
        DB::transaction(function () use ($request, $item) {
            $locked = Item::lockForUpdate()->findOrFail($item->id);
            $userId = $request->user()->id;
            $existing = $locked->applications()->where('user_id', $userId)->first();
            if ($locked->status !== 'published' || $locked->starts_at->lte(now())) {
                throw ValidationException::withMessages(['application' => 'Запис закрито']);
            }
            if ($existing?->status === 'active') {
                throw ValidationException::withMessages(['application' => 'Заявка вже існує']);
            }
            if ($locked->activeApplications()->count() >= $locked->capacity) {
                throw ValidationException::withMessages(['application' => 'Місць немає']);
            }
            Application::updateOrCreate(['item_id' => $locked->id, 'user_id' => $userId],
                ['status' => 'active']);
        }, 3);

        return back()->with('success', 'Заявку подано');
    }

    public function destroy(Request $request, Item $item)
    {
        DB::transaction(function () use ($request, $item) {
            $locked = Item::lockForUpdate()->findOrFail($item->id);
            $application = $locked->applications()
                ->where('user_id', $request->user()->id)
                ->where('status', 'active')->firstOrFail();
            $application->update(['status' => 'cancelled']);
        }, 3);

        return back()->with('success', 'Заявку скасовано');
    }
}
