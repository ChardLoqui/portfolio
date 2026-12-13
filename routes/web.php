<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

Route::get('/api/works', [WorkController::class, 'index']);
Route::get('/api/profile', fn () => config('portfolio.profile'));
Route::get('/media/{file}', [MediaController::class, 'show'])->where('file', '[^/]+');

// Every other URL boots the Vue single-page app.
Route::view('/{any?}', 'app')->where('any', '^(?!api|media).*$');
