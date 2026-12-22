<?php

declare(strict_types=1);

namespace App\Modules\Series\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Show extends Model
{
    protected $table = 'series_shows';

    protected $fillable = [
        'ulid',
        'tmdb_id',
        'name',
        'original_name',
        'overview',
        'poster_path',
        'backdrop_path',
        'status',
        'first_air_date',
        'vote_average',
        'genres',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'genres' => 'array',
        'first_air_date' => 'date',
        'vote_average' => 'decimal:2',
    ];

    public function getRouteKeyName(): string
    {
        return 'ulid';
    }

    /** @return HasMany<Season, $this> */
    public function seasons(): HasMany
    {
        return $this->hasMany(Season::class)->orderBy('season_number');
    }

    /** @return HasMany<CastMember, $this> */
    public function castMembers(): HasMany
    {
        return $this->hasMany(CastMember::class)->orderBy('sort_order');
    }

    /** @return HasMany<Episode, $this> */
    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class);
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
        return $this->first_air_date?->year;
    }
}
