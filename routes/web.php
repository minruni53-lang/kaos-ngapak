<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesainController;
use App\Http\Controllers\Admin\DesainController as AdminDesainController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::resource('desain', DesainController::class);

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('desain', AdminDesainController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
    });
});