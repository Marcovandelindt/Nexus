<?php

declare(strict_types=1);

use App\Modules\News\Controllers\DashboardController;
use App\Modules\News\Controllers\FeedItemController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('news')->name('news.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/items/{item}/read', [FeedItemController::class, 'markRead'])->name('items.read');
});
