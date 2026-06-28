<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ModelController;
use App\Http\Controllers\Admin\CarController;

Route::prefix('admin')->group(function () {
    Route::resource('brands', BrandController::class);
    Route::resource('models', ModelController::class);
    Route::resource('cars', CarController::class);
});