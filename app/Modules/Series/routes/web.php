<?php

declare(strict_types=1);

use App\Modules\Series\Controllers\AddShowController;
use App\Modules\Series\Controllers\CastController;
use App\Modules\Series\Controllers\NetflixImportController;
use App\Modules\Series\Controllers\ResyncController;
use App\Modules\Series\Controllers\SeasonWatchController;
use App\Modules\Series\Controllers\ShowController;
use App\Modules\Series\Controllers\StatsController;
use App\Modules\Series\Controllers\TmdbSearchController;
use App\Modules\Series\Controllers\WatchController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('series')->name('series.')->group(function () {
    Route::get('/', [ShowController::class, 'index'])->name('shows.index');
    Route::get('/stats', [StatsController::class, 'index'])->name('stats');
    Route::get('/cast/{person}', [CastController::class, 'show'])->name('cast.show')->whereNumber('person');
    Route::get('/add', [TmdbSearchController::class, 'index'])->name('tmdb.search');
    Route::post('/add', [AddShowController::class, 'store'])->name('shows.store');
    Route::get('/netflix-import', [NetflixImportController::class, 'index'])->name('netflix-import.index');
    Route::post('/netflix-import', [NetflixImportController::class, 'store'])->name('netflix-import.store');
    Route::get('/netflix-import/review', [NetflixImportController::class, 'review'])->name('netflix-import.review');
    Route::patch('/netflix-import/toggle-show', [NetflixImportController::class, 'toggleShow'])->name('netflix-import.toggle-show');
    Route::delete('/netflix-import', [NetflixImportController::class, 'destroy'])->name('netflix-import.destroy');
    Route::post('/episodes/{episode}/watches', [WatchController::class, 'store'])->name('watches.store');
    Route::delete('/watches/{watch}', [WatchController::class, 'destroy'])->name('watches.destroy');
    Route::post('/seasons/{season}/watches', [SeasonWatchController::class, 'store'])->name('season-watches.store');
    Route::delete('/{show}', [ShowController::class, 'destroy'])->name('shows.destroy');
    Route::post('/{show}/resync', [ResyncController::class, 'store'])->name('shows.resync');
    Route::get('/{show}', [ShowController::class, 'show'])->name('shows.show');
});
