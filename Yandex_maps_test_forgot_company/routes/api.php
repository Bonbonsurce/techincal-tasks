<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrganizationController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('auth.login');

Route::middleware('auth')->group(function (): void {
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('/auth/me', [AuthController::class, 'me'])->name('auth.me');

    Route::get('/organization', [OrganizationController::class, 'show'])->name('organization.show');
    Route::put('/organization', [OrganizationController::class, 'update'])->name('organization.update');
    Route::get('/organization/parse-status', [OrganizationController::class, 'parseStatus'])->name('organization.parse-status');
    Route::post('/organization/refresh', [OrganizationController::class, 'refresh'])->name('organization.refresh');

    Route::get('/organization/reviews', [ReviewController::class, 'index'])->name('organization.reviews');
});
