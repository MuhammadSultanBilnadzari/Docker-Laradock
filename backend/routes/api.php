<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\LoginController;
use App\Http\Controllers\Api\Admin\MahasiswaController;
use App\Http\Controllers\Admin\AuthController;
Route::get('/hello', function () {
	return response()->json([
		'message' => 'hello'
	]);
});
Route::prefix('admin')->group(function () {
    Route::post('/login', [LoginController::class, 'login']);

    Route::middleware('auth:api_admin')->group(function () {
	Route::get('/user', [LoginController::class, 'getUser']);
	Route::get('/refresh', [LoginController::class, 'refreshToken']);
	Route::post('/logout', [LoginController::class, 'logout']);

   	Route::apiResource('/mahasiswas', MahasiswaController::class)
	     ->except(['create', 'edit']);

    });
});
