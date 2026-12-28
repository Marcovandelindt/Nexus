<?php

declare(strict_types=1);

use App\Modules\PlayStation\Controllers\GameController;
use App\Modules\PlayStation\Controllers\GameCostController;
use App\Modules\PlayStation\Controllers\GameNoteController;
use App\Modules\PlayStation\Controllers\GameTodoController;
use App\Modules\PlayStation\Controllers\ScreensaverController;
use App\Modules\PlayStation\Controllers\StatsController;
use App\Modules\PlayStation\Controllers\SyncController;
use App\Modules\PlayStation\Controllers\TrophySyncController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('playstation')->name('playstation.')->group(function () {
    Route::post('/sync', [SyncController::class, 'store'])->name('sync');
    Route::get('/stats', [StatsController::class, 'index'])->name('stats');
    Route::get('/screensaver', [ScreensaverController::class, 'index'])->name('screensaver');
    Route::get('/', [GameController::class, 'index'])->name('games.index');
    Route::get('/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::patch('/{game}', [GameController::class, 'update'])->name('games.update');
    Route::post('/{game}/costs', [GameCostController::class, 'store'])->name('games.costs.store');
    Route::delete('/{game}/costs/{cost}', [GameCostController::class, 'destroy'])->name('games.costs.destroy');
    Route::post('/{game}/trophies/sync', [TrophySyncController::class, 'store'])->name('games.trophies.sync');
    Route::post('/{game}/notes', [GameNoteController::class, 'store'])->name('games.notes.store');
    Route::delete('/{game}/notes/{note}', [GameNoteController::class, 'destroy'])->name('games.notes.destroy');
    Route::post('/{game}/todos', [GameTodoController::class, 'store'])->name('games.todos.store');
    Route::patch('/{game}/todos/{todo}', [GameTodoController::class, 'update'])->name('games.todos.update');
    Route::delete('/{game}/todos/{todo}', [GameTodoController::class, 'destroy'])->name('games.todos.destroy');
    Route::get('/{game}', [GameController::class, 'show'])->name('games.show');
});
