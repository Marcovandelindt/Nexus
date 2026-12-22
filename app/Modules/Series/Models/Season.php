<?php

declare(strict_types=1);

namespace App\Modules\Series\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Season extends Model
{
    protected $table = 'series_seasons';

    protected $fillable = [
        'show_id',
        'tmdb_id',
        'season_number',
        'name',
        'overview',
        'poster_path',
        'episode_count',
        'air_date',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'air_date' => 'date',
    ];

    /** @return BelongsTo<Show, $this> */
    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class);
    }

    /** @return HasMany<Episode, $this> */
    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class)->orderBy('episode_number');
    }

    public function posterUrl(string $size = 'w185'): ?string
    {
        if ($this->poster_path === null) {
            return null;
        }

        return 'https://image.tmdb.org/t/p/'.$size.$this->poster_path;
    }
}
