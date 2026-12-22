<?php

declare(strict_types=1);

use App\Modules\Music\Controllers\AlbumController;
use App\Modules\Music\Controllers\ArtistController;
use App\Modules\Music\Controllers\AuthController;
use App\Modules\Music\Controllers\DashboardController;
use App\Modules\Music\Controllers\ImportController;
use App\Modules\Music\Controllers\SyncController;
use App\Modules\Music\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('music')->name('music.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/auth', [AuthController::class, 'redirect'])->name('auth.redirect');
    Route::get('/auth/callback', [AuthController::class, 'callback'])->name('auth.callback');
    Route::get('/import', [ImportController::class, 'show'])->name('import.show');
    Route::post('/import', [ImportController::class, 'store'])->name('import.store');
    Route::post('/sync', [SyncController::class, 'store'])->name('sync');
    Route::get('/tracks/{track}', [TrackController::class, 'show'])->name('tracks.show');
    Route::get('/artists/{artist}', [ArtistController::class, 'show'])->name('artists.show');
    Route::get('/albums/{album}', [AlbumController::class, 'show'])->name('albums.show');
});
