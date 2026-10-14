<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productos', [HomeController::class, 'index'])->name('products');
Route::get('/ofertas', function () {
    return redirect()->route('home', ['featured' => 1]);
})->name('offers');
