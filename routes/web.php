<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\KapcsolatController;
use App\Http\Controllers\UzenetController;
use App\Http\Controllers\DiagramController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth routes are provided by Breeze/Fortify/etc.
// After installing Breeze: php artisan route:list will show /login, /register, etc.

Route::middleware(['auth'])->group(function () {
    Route::get('/uzenetek', [UzenetController::class, 'index'])->name('uzenetek.index');
    Route::resource('films', FilmController::class)->except(['show']); // CRUD for Film
    Route::get('/diagram', [DiagramController::class, 'index'])->name('diagram.index');
    Route::post('/kapcsolat', [KapcsolatController::class, 'store'])->name('kapcsolat.store');
});

Route::get('/kapcsolat', [KapcsolatController::class, 'create'])->name('kapcsolat.create');

// Admin-only area
Route::middleware(['auth', 'can:admin'])->group(function(){
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->name('dashboard');


require __DIR__ . '/auth.php';

