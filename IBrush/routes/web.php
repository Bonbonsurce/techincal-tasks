<?php

use Illuminate\Support\Facades\Route;

Route::get('/empty/slots', [\App\Http\Controllers\SlotController::class, 'indexFree']);
Route::get('/me/slots', [\App\Http\Controllers\SlotController::class, 'indexMe']);
Route::get('/book/slots/{id}', [\App\Http\Controllers\SlotController::class, 'book']);
Route::get('/reject/slots/{id}', [\App\Http\Controllers\SlotController::class, 'reject']);
