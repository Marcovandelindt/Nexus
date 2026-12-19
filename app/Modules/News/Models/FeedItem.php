<?php

declare(strict_types=1);

namespace App\Modules\News\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class FeedItem extends Model
{
    protected $table = 'news_feed_items';

    protected $fillable = [
        'ulid',
        'feed_id',
        'guid',
        'title',
        'url',
        'summary',
        'published_at',
        'is_read',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'ulid';
    }

    /** @return BelongsTo<Feed, $this> */
    public function feed(): BelongsTo
    {
        return $this->belongsTo(Feed::class);
    }
}
