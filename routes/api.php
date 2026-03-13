<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\CampamentoController;
use App\Http\Controllers\RegPointEr26Controller;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('api.token')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::post('/change-password', [AuthController::class, 'changePassword'])
        ->name('api.change-password');
    Route::get('/campamentos/options', [CampamentoController::class, 'optionsApi'])
        ->name('api.campamentos.options');
    Route::post('/reg-point-er-26', [RegPointEr26Controller::class, 'storeApi'])
        ->name('api.reg-point-er-26.store');
    Route::post('/reg-point-er-26/bulk', [RegPointEr26Controller::class, 'bulkStoreApi'])
        ->name('api.reg-point-er-26.bulk-store');
});
