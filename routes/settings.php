<?php

use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Middleware\BlockDemo;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');

    // Not for the shared demo account.
    Route::middleware(BlockDemo::class)->group(function () {
        Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('settings/password', [PasswordController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
    });
});
