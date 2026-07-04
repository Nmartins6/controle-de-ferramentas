<?php

use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ToolCategoryController;
use App\Http\Controllers\ToolTypeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/positions/{position}/deactivate', [PositionController::class, 'deactivate'])
        ->name('positions.deactivate');
    Route::resource('positions', PositionController::class)->except(['show', 'destroy']);

    Route::patch('/employees/{employee}/deactivate', [EmployeeProfileController::class, 'deactivate'])
        ->name('employees.deactivate');
    Route::resource('employees', EmployeeProfileController::class)
        ->parameters(['employees' => 'employee'])
        ->except(['destroy']);

    Route::patch('/tool-categories/{toolCategory}/deactivate', [ToolCategoryController::class, 'deactivate'])
        ->name('tool-categories.deactivate');
    Route::resource('tool-categories', ToolCategoryController::class)
        ->parameters(['tool-categories' => 'toolCategory'])
        ->except(['destroy']);

    Route::patch('/tool-types/{toolType}/deactivate', [ToolTypeController::class, 'deactivate'])
        ->name('tool-types.deactivate');
    Route::resource('tool-types', ToolTypeController::class)
        ->parameters(['tool-types' => 'toolType'])
        ->except(['destroy']);
});

require __DIR__.'/auth.php';
