<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('login', function() {
    return view('login');
})->name('login');

Route::post('login', LoginController::class)->name('login.attempt');

Route::view('admin', 'admin')->name('admin');