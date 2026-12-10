<?php

use App\Http\Controllers\Web\AdminViewController;
use App\Http\Controllers\Web\CaseImageController;
use App\Http\Controllers\Web\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/storage/cases/{serviceSlug}/{filename}', [CaseImageController::class, 'show'])
    ->where([
        'serviceSlug' => '[\p{L}\p{N}_-]+',
        'filename' => '[A-Za-z0-9_-]+\.(?i:jpe?g|png|webp)',
    ]);
Route::get('/storage/homepage-media/{filename}', [CaseImageController::class, 'showHomepageMedia'])
    ->where([
        'filename' => '[A-Za-z0-9_-]+\.(?i:jpe?g|png|webp)',
    ]);
Route::get('/admin/login', [AdminViewController::class, 'login'])->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminViewController::class, 'dashboard'])->name('admin.dashboard');
});
