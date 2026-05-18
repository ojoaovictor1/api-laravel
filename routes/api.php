<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['message' => 'pong']);
});

Route::get('/banners', [App\Http\Controllers\BannerController::class, 'getAllBanners']);
Route::get('/products', [App\Http\Controllers\ProductController::class, 'getAllProducts']);