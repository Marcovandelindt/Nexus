<?php

declare(strict_types=1);

use App\Modules\Series\Controllers\AddShowController;
use App\Modules\Series\Controllers\CastController;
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
    Route::post('/episodes/{episode}/watches', [WatchController::class, 'store'])->name('watches.store');
    Route::delete('/watches/{watch}', [WatchController::class, 'destroy'])->name('watches.destroy');
    Route::post('/seasons/{season}/watches', [SeasonWatchController::class, 'store'])->name('season-watches.store');
    Route::post('/{show}/resync', [ResyncController::class, 'store'])->name('shows.resync');
    Route::get('/{show}', [ShowController::class, 'show'])->name('shows.show');
});
