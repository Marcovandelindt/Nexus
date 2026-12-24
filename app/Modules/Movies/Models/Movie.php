<?php

declare(strict_types=1);

namespace App\Modules\Movies\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Movie extends Model
{
    protected $table = 'movies_movies';

    protected $fillable = [
        'ulid',
        'tmdb_id',
        'name',
        'original_name',
        'overview',
        'poster_path',
        'backdrop_path',
        'status',
        'release_date',
        'vote_average',
        'runtime',
        'genres',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'genres' => 'array',
        'release_date' => 'date',
        'vote_average' => 'decimal:2',
    ];

    public function getRouteKeyName(): string
    {
        return 'ulid';
    }

    /** @return HasMany<Watch, $this> */
    public function watches(): HasMany
    {
        return $this->hasMany(Watch::class)->orderByDesc('watched_date');
    }

    /** @return HasMany<CastMember, $this> */
    public function castMembers(): HasMany
    {
        return $this->hasMany(CastMember::class)->orderBy('sort_order');
    }

    public function posterUrl(string $size = 'w342'): ?string
    {
        if ($this->poster_path === null) {
            return null;
        }

        return 'https://image.tmdb.org/t/p/'.$size.$this->poster_path;
    }

    public function backdropUrl(string $size = 'w1280'): ?string
    {
        if ($this->backdrop_path === null) {
            return null;
        }

        return 'https://image.tmdb.org/t/p/'.$size.$this->backdrop_path;
    }

    public function year(): ?int
    {
        return $this->release_date?->year;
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
}
