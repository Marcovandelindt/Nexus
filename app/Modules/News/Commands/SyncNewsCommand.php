<?php

declare(strict_types=1);

namespace App\Modules\News\Commands;

use App\Modules\News\Actions\SyncFeeds;
use Illuminate\Console\Command;

final class SyncNewsCommand extends Command
{
    protected $signature = 'news:sync';

    protected $description = 'Fetch and store latest items from all active RSS feeds';

    public function handle(SyncFeeds $action): int
    {
        $result = $action->execute();

        $this->info("Synced {$result['synced']} new item(s), skipped {$result['skipped']} already known.");

        foreach ($result['errors'] as $error) {
            $this->warn($error);
        }

        return $result['errors'] !== [] ? self::FAILURE : self::SUCCESS;
    }
}
