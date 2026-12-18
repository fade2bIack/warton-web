<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/lokasi', [PageController::class, 'location'])->name('location');

// Halaman sementara agar klik "Menu" tidak 404 (dikerjakan di Hari 4)
Route::view('/menu', 'pages.menu-placeholder')->name('menu.index');