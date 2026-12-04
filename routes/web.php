<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'can:admin'])->group(function () {
        Route::view('/', 'admin.index')->name('index');
        Route::resource('items', AdminItemController::class)->except('show');
    });
