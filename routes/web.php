<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortController;
use App\Http\Controllers\ShortRedirectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/s/{shortUrl}', ShortRedirectController::class)->name('short.redirect');

Route::get('/short/create', [ShortController::class, 'create'])->name('short.create');
Route::post('/short', [ShortController::class, 'store'])->name('short.store');
Route::get('/short/{shortUrl}', [ShortController::class, 'show'])->name('short.show');
