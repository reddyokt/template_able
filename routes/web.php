<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'front.home')->name('home');
Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::view('/dashboard/horizontal', 'dashboard.horizontal')->name('dashboard.horizontal');
