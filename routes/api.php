<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PhonebookController;

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->name('register');
    Route::post('login', [AuthController::class, 'login'])->name('login');

    Route::middleware('jwt')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
    });
});

Route::middleware('jwt')->group(function () {

    // Semua user login boleh lihat
    Route::get('phonebooks', [PhonebookController::class, 'index']);
    Route::get('phonebooks/{phonebook}', [PhonebookController::class, 'show']);

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::post('phonebooks', [PhonebookController::class, 'store']);
        Route::put('phonebooks/{phonebook}', [PhonebookController::class, 'update']);
        Route::delete('phonebooks/{phonebook}', [PhonebookController::class, 'destroy']);
    });
});
