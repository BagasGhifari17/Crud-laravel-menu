<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', [MenuController::class, 'dashboard'])->name('dashboard');
Route::resource('menus', MenuController::class);

