<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookController;
use App\Http\Controllers\Api\V1\BookSearchController;
use App\Http\Controllers\Api\V1\FilmController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('books/search', BookSearchController::class);
        Route::apiResource('books', BookController::class);

        Route::prefix('auth')
            ->controller(AuthController::class)
            ->group(function () {
                Route::delete('/logout', 'destroy');
            });

        Route::apiResource('films', FilmController::class);
    });

Route::prefix('v1/auth')
    ->controller(AuthController::class)
    ->group(function () {
        Route::post('/login', 'store')->name('login');
    });
