<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('posts.index');

Route::get('/map', [MapController::class, 'index']);

Route::get('/api/weather/{city}', [MapController::class, 'getWeather']);