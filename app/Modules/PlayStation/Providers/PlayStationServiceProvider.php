<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Providers;

use App\Modules\PlayStation\Actions\SyncPlayStationSessions;
use Illuminate\Support\ServiceProvider;

final class PlayStationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SyncPlayStationSessions::class, function () {
            return new SyncPlayStationSessions(
                username: (string) config('playstation.username', 'Marchoofd'),
            );
        });
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
    }
}
