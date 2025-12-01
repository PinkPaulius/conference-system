<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Admin\HomeController as AdminHome;
use App\Http\Controllers\Admin\UsersController as AdminUsers;
use App\Http\Controllers\Admin\ConferencesController as AdminConferences;

// Main home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Client subsystem
Route::prefix('client')->name('client.')->middleware('fake:client')->group(function () {
    Route::get('conferences', [ClientController::class, 'index'])->name('conferences.index');
    Route::get('conferences/{id}', [ClientController::class, 'show'])->name('conferences.show');
    Route::post('conferences/{id}/register', [ClientController::class, 'register'])->name('conferences.register');
});

// Employee subsystem
Route::prefix('employee')->name('employee.')->middleware('fake:employee')->group(function () {
    Route::get('conferences', [EmployeeController::class, 'index'])->name('conferences.index');
    Route::get('conferences/{id}', [EmployeeController::class, 'show'])->name('conferences.show');
});

// Admin subsystem
Route::prefix('admin')->name('admin.')->middleware('fake:admin')->group(function () {
    Route::get('/', [AdminHome::class, 'index'])->name('home');

    // Users management
    Route::get('users', [AdminUsers::class, 'index'])->name('users.index');
    Route::get('users/{id}/edit', [AdminUsers::class, 'edit'])->name('users.edit');
    Route::post('users/{id}', [AdminUsers::class, 'update'])->name('users.update');

    // Conferences management
    Route::get('conferences', [AdminConferences::class, 'index'])->name('conferences.index');
    Route::get('conferences/create', [AdminConferences::class, 'create'])->name('conferences.create');
    Route::post('conferences', [AdminConferences::class, 'store'])->name('conferences.store');
    Route::get('conferences/{id}/edit', [AdminConferences::class, 'edit'])->name('conferences.edit');
    Route::put('conferences/{id}', [AdminConferences::class, 'update'])->name('conferences.update');
    Route::delete('conferences/{id}', [AdminConferences::class, 'destroy'])->name('conferences.destroy');
});

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['lt', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');
