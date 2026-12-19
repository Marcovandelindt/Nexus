<?php

declare(strict_types=1);

namespace App\Modules\News\Actions;

use App\Modules\News\Models\Feed;
use App\Modules\News\Models\FeedItem;
use App\Modules\News\Services\RssFetcher;
use Illuminate\Support\Str;
use Throwable;

final class SyncFeeds
{
    public function __construct(private readonly RssFetcher $fetcher) {}

    /**
     * @return array{synced: int, skipped: int, errors: list<string>}
     */
    public function execute(): array
    {
        $synced = 0;
        $skipped = 0;
        $errors = [];

        foreach (Feed::where('is_active', true)->get() as $feed) {
            try {
                $items = $this->fetcher->fetch($feed->url);

                foreach ($items as $item) {
                    $record = FeedItem::firstOrNew([
                        'feed_id' => $feed->id,
                        'guid' => $item['guid'],
                    ]);

                    if (! $record->exists) {
                        $record->ulid = strtolower((string) Str::ulid());
                        $record->fill([
                            'feed_id' => $feed->id,
                            'title' => $item['title'],
                            'url' => $item['url'],
                            'summary' => $item['summary'],
                            'published_at' => $item['published_at'],
                        ])->save();
                        $synced++;
                    } else {
                        $skipped++;
                    }
                }

                $feed->update(['last_synced_at' => now()]);
            } catch (Throwable $e) {
                $errors[] = "{$feed->name}: {$e->getMessage()}";
            }
        }

        return compact('synced', 'skipped', 'errors');
    }
}
