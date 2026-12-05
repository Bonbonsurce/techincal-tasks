<?php

use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('settings')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/settings', [SettingsController::class, 'show'])->name('settings');
});
