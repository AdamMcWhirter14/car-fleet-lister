<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemsController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/items', ItemsController::class);

Route::get('/items/lowstock/{threshold}', [ItemsController::class, 'lowStock'])
    ->name('items.lowstock');