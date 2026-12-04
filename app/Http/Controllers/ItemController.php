<?php

namespace App\Http\Controllers;

class ItemController extends Controller
{
    private function items(): array
    {
        return [
            ['id' => 1, 'title' => 'Конференція', 'description' => 'Тимчасовий опис конференції.'],
            ['id' => 2, 'title' => 'Тренінг', 'description' => 'Тимчасовий опис тренінгу.'],
            ['id' => 3, 'title' => 'Змагання', 'description' => 'Тимчасовий опис змагання.'],
        ];
    }

    public function index()
    {
        return view('items.index', ['items' => $this->items()]);
    }

    public function show($item)
    {
        $found = collect($this->items())->firstWhere('id', (int) $item);
        abort_if($found === null, 404);

        return view('items.show', ['item' => $found]);
    }
}
