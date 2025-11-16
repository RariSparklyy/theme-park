<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


// DEBUG ROUTE - Add this
Route::get('/debug', function () {
    return response()->json([
        'inertia_exists' => class_exists('Inertia\Inertia'),
        'view_exists' => view()->exists('app'),
        'welcome_blade_exists' => view()->exists('welcome'),
        'welcome_jsx_exists' => file_exists(resource_path('js/Pages/Welcome.jsx')),
        'middleware_exists' => class_exists('App\Http\Middleware\HandleInertiaRequests'),
    ]);
});

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
