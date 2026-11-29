<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AuthController;

Route::middleware('web')->prefix('admin')->name('admin.')->group(function () {

    // Guest Routes
    Route::middleware('guest:admin')->group(function () {

        Route::get('l0gin', [AuthController::class, 'getLogin'])
            ->name('login');

        Route::post('/l0gin', [AuthController::class, 'sendLogin'])
            ->name('login.submit');

    });

    // Authenticated Routes
    Route::middleware('auth:admin')->group(function () {

        Route::any('/logout',[AuthController::class, 'logout'])
            ->name('logout');

        Route::get('/dashboard', [AuthController::class, 'dashboard'])
            ->name('dashboard')
            ->middleware('permission:dashboard index');

    });

});
