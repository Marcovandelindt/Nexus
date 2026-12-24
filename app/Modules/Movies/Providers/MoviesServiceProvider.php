<?php

declare(strict_types=1);

namespace App\Modules\Movies\Providers;

use App\Modules\Movies\Actions\AddMovie;
use App\Modules\Movies\Services\TmdbClient;
use Illuminate\Support\ServiceProvider;

final class MoviesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TmdbClient::class, fn () => new TmdbClient);

        $this->app->bind(AddMovie::class, fn ($app) => new AddMovie($app->make(TmdbClient::class)));
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
    }
}
