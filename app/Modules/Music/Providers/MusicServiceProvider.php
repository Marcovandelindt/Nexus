<?php

declare(strict_types=1);

namespace App\Modules\Music\Providers;

use App\Modules\Music\Commands\SyncRecentlyPlayedCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

final class MusicServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->commands([SyncRecentlyPlayedCommand::class]);
        }

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
            $schedule->command(SyncRecentlyPlayedCommand::class)->everyThirtyMinutes();
        });
    }
}
