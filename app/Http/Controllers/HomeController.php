<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', ['items' => [
            ['id' => 1, 'title' => 'Конференція', 'description' => 'Тимчасовий запис для перевірки шаблону.'],
            ['id' => 2, 'title' => 'Тренінг', 'description' => 'Тимчасовий запис для перевірки шаблону.'],
            ['id' => 3, 'title' => 'Змагання', 'description' => 'Тимчасовий запис для перевірки шаблону.'],
        ]]);
    }
}
