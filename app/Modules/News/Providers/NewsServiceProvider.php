<?php

declare(strict_types=1);

namespace App\Modules\News\Providers;

use App\Modules\News\Commands\SyncNewsCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

final class NewsServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (! config('modules.news.enabled')) {
            return;
        }

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->commands([SyncNewsCommand::class]);
        }

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
            $schedule->command(SyncNewsCommand::class)
                ->hourly()
                ->withoutOverlapping()
                ->name('news:sync');
        });
    }
}
