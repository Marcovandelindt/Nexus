<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\News\Models\Feed;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsFeedsSeeder extends Seeder
{
    public function run(): void
    {
        $feeds = [
            ['name' => 'The Verge — AI', 'url' => 'https://www.theverge.com/rss/ai-artificial-intelligence/index.xml', 'category' => 'ai'],
            ['name' => 'Ars Technica', 'url' => 'https://feeds.arstechnica.com/arstechnica/index', 'category' => 'ai'],
            ['name' => 'MIT Technology Review', 'url' => 'https://www.technologyreview.com/feed/', 'category' => 'ai'],
            ['name' => 'Krebs on Security', 'url' => 'https://krebsonsecurity.com/feed/', 'category' => 'security'],
            ['name' => 'The Hacker News', 'url' => 'https://feeds.feedburner.com/TheHackersNews', 'category' => 'security'],
            ['name' => 'Schneier on Security', 'url' => 'https://www.schneier.com/feed/atom/', 'category' => 'security'],
        ];

        foreach ($feeds as $data) {
            $feed = Feed::firstOrNew(['url' => $data['url']]);

            if (! $feed->exists) {
                $feed->ulid = strtolower((string) Str::ulid());
                $feed->fill($data)->save();
            }
        }
    }
}
