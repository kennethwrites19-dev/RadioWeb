<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MusicController; 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;

// Video Routes
Route::get('/videos/upload', [VideoController::class, 'create'])->name('videos.create');
Route::post('/videos/upload', [VideoController::class, 'store'])->name('videos.store');
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::post('/videos/{id}/comment', [VideoController::class, 'addComment'])->name('videos.comment');
Route::get('/videos/{id}', [VideoController::class, 'show'])->name('videos.show'); 

// Music Routes
Route::post('/music/upload', [MusicController::class, 'store'])->name('music.store');


// Auth and other general routes
Route::get('/', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'showRegisterForm']);
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/settings', [PageController::class, 'settings']);
Route::get('/notif', [PageController::class, 'notif'] );
Route::get('/admin', [PageController::class, 'admin'])->middleware('auth');
Route::get('/library', [LibraryController::class, 'index'])->name('library');



// Settings Routes
Route::middleware('auth')->group(function () {
Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::patch('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.updateProfile');
Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');
Route::post('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.updatePreferences');
Route::delete('/settings/account', [SettingsController::class, 'destroy'])->name('settings.destroy');
});

// Auth actions
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');