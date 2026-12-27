<?php

declare(strict_types=1);

use App\Modules\Movies\Controllers\AddMovieController;
use App\Modules\Movies\Controllers\MovieController;
use App\Modules\Movies\Controllers\PersonController;
use App\Modules\Movies\Controllers\TmdbSearchController;
use App\Modules\Movies\Controllers\WatchController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('movies')->name('movies.')->group(function () {
    Route::get('/', [MovieController::class, 'index'])->name('index');
    Route::get('/add', [TmdbSearchController::class, 'index'])->name('tmdb.search');
    Route::post('/add', [AddMovieController::class, 'store'])->name('store');
    Route::post('/{movie}/watches', [WatchController::class, 'store'])->name('watches.store');
    Route::delete('/watches/{watch}', [WatchController::class, 'destroy'])->name('watches.destroy');
    Route::delete('/{movie}', [MovieController::class, 'destroy'])->name('destroy');
    Route::get('/{movie}', [MovieController::class, 'show'])->name('show');
});

Route::middleware(['web', 'auth'])
    ->get('/people/{person}', [PersonController::class, 'show'])
    ->name('people.show')
    ->whereNumber('person');
