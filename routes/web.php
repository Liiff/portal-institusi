<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities');
Route::get('/agenda', [PublicController::class, 'events'])->name('events');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])->name('news.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/admin', DashboardController::class)->name('admin.dashboard');

    Route::resource('admin/berita', PostController::class)
        ->parameters(['berita' => 'post'])
        ->names('admin.posts');

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::resource('hero-slider', HeroSlideController::class)->parameters(['hero-slider' => 'hero_slide'])->names('admin.hero-slides');
        Route::resource('halaman', PageController::class)->parameters(['halaman' => 'page'])->names('admin.pages');
        Route::resource('program-studi', StudyProgramController::class)->parameters(['program-studi' => 'study_program'])->names('admin.study-programs');
        Route::resource('fasilitas', FacilityController::class)->parameters(['fasilitas' => 'facility'])->names('admin.facilities');
        Route::resource('testimoni', TestimonialController::class)->parameters(['testimoni' => 'testimonial'])->names('admin.testimonials');
        Route::resource('tautan', SiteLinkController::class)->parameters(['tautan' => 'site_link'])->names('admin.site-links');
        Route::resource('agenda', EventController::class)->parameters(['agenda' => 'event'])->names('admin.events');
        Route::resource('pengguna', UserController::class)->parameters(['pengguna' => 'user'])->names('admin.users');
    });
});
