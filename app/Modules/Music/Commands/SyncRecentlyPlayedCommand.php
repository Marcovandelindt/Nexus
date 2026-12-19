<?php

declare(strict_types=1);

namespace App\Modules\Music\Commands;

use App\Modules\Music\Actions\SyncRecentlyPlayed;
use Illuminate\Console\Command;
use Throwable;

final class SyncRecentlyPlayedCommand extends Command
{
    protected $signature = 'music:sync-recently-played';

    protected $description = 'Sync the last 50 recently played tracks from Spotify';

    public function handle(SyncRecentlyPlayed $action): int
    {
        try {
            $count = $action->execute();
            $this->info("Stored {$count} new play(s).");
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
