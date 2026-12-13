<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities');
Route::get('/agenda', [PublicController::class, 'events'])->name('events');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])->name('news.show');
