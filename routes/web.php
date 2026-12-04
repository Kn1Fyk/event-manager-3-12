<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\StatisticsController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/items/{item}/application', [ApplicationController::class, 'store'])
        ->name('applications.store');
    Route::delete('/items/{item}/application', [ApplicationController::class, 'destroy'])
        ->name('applications.destroy');
});

Route::get('/profile', [ProfileController::class, 'index'])
    ->middleware('auth')->name('profile');

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'can:admin'])->group(function () {
        Route::view('/', 'admin.index')->name('index');
        Route::resource('items', AdminItemController::class)->except('show');
        Route::get('/statistics', [StatisticsController::class, 'index'])
            ->name('statistics');
        Route::get('/items/{item}/applications', [StatisticsController::class, 'itemApplications'])
            ->name('items.applications');
    });
