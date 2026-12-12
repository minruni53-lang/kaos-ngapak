<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PengajuanDesainApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/desain', [PengajuanDesainApiController::class, 'index']);
Route::get('/desain/{id}', [PengajuanDesainApiController::class, 'show']);