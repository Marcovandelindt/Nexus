<?php

declare(strict_types=1);

namespace App\Modules\Music\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Play extends Model
{
    protected $table = 'music_plays';

    protected $fillable = [
        'track_id',
        'played_at',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'played_at' => 'datetime',
    ];

    /** @return BelongsTo<Track, $this> */
    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class, 'track_id');
    }
}
