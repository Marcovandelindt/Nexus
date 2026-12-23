<?php

declare(strict_types=1);

namespace App\Modules\Series\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Episode extends Model
{
    protected $table = 'series_episodes';

    protected $fillable = [
        'season_id',
        'show_id',
        'tmdb_id',
        'episode_number',
        'name',
        'overview',
        'air_date',
        'still_path',
        'runtime',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'air_date' => 'date',
    ];

    /** @return BelongsTo<Season, $this> */
    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    /** @return BelongsTo<Show, $this> */
    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class);
    }

    /** @return HasMany<Watch, $this> */
    public function watches(): HasMany
    {
        return $this->hasMany(Watch::class)->orderByDesc('watched_date');
    }

    public function isWatched(): bool
    {
        return $this->watches()->exists();
    }

    public function formattedRuntime(): ?string
    {
        if ($this->runtime === null) {
            return null;
        }

        if ($this->runtime < 60) {
            return $this->runtime.'m';
        }

        $hours = intdiv($this->runtime, 60);
        $minutes = $this->runtime % 60;

        return $minutes > 0 ? "{$hours}h {$minutes}m" : "{$hours}h";
    }

    public function stillUrl(string $size = 'w300'): ?string
    {
        if ($this->still_path === null) {
            return null;
        }

        return 'https://image.tmdb.org/t/p/'.$size.$this->still_path;
    }
}
