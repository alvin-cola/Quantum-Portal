<?php

use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::view('/announcements', 'pages.announcements')->name('announcements.index');
Route::get('/announcements/{announcement:slug}', [PortalController::class, 'announcement'])->name('announcements.show');
Route::view('/resources', 'pages.resources')->name('resources.index');
Route::get('/documents/{document}/download', [PortalController::class, 'download'])->name('documents.download');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::get('/health', [PortalController::class, 'health'])->name('health');

Route::middleware('guest')->group(function () {
    Route::view('/admin/login', 'pages.admin.login')->name('login');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'pages.admin.dashboard')->name('dashboard');
    Route::post('/logout', [PortalController::class, 'logout'])->name('logout');
});
