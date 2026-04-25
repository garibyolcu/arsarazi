<?php

use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\ListingController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/listings', [ListingController::class, 'index']);
    Route::get('/listings/featured', [ListingController::class, 'featured']);
    Route::get('/listings/{slug}', [ListingController::class, 'show']);

    Route::get('/blog', [BlogController::class, 'index']);
    Route::get('/blog/{slug}', [BlogController::class, 'show']);

    Route::get('/currency/rates', [CurrencyController::class, 'rates']);
});
