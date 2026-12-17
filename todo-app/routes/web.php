<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [TaskController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Task CRUD (S1.2 + S1.3)
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::post('/tasks/{task}/uncomplete', [TaskController::class, 'uncomplete'])->name('tasks.uncomplete');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Placeholder section routes — replaced by real views in S2.3, S2.4, S3.1, S3.2
    Route::get('/inbox',     fn () => Inertia::render('ComingSoon', ['section' => 'Inbox']))->name('inbox');
    Route::get('/stale',     fn () => Inertia::render('ComingSoon', ['section' => 'Stale']))->name('stale');
    Route::get('/completed', fn () => Inertia::render('ComingSoon', ['section' => 'Completed']))->name('completed');
    Route::get('/insights',  fn () => Inertia::render('ComingSoon', ['section' => 'Insights']))->name('insights');
    Route::get('/settings',  fn () => Inertia::render('ComingSoon', ['section' => 'Settings']))->name('settings');
});

require __DIR__.'/auth.php';
