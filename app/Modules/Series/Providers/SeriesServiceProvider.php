<?php

declare(strict_types=1);

namespace App\Modules\Series\Providers;

use App\Modules\Series\Actions\AddShow;
use App\Modules\Series\Services\TmdbClient;
use Illuminate\Support\ServiceProvider;

final class SeriesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TmdbClient::class, fn () => new TmdbClient);

        $this->app->bind(AddShow::class, fn ($app) => new AddShow($app->make(TmdbClient::class)));
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
    }
}
