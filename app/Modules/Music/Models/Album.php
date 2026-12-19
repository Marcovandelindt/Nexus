<?php

declare(strict_types=1);

namespace App\Modules\Music\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Album extends Model
{
    protected $table = 'music_albums';

    protected $fillable = [
        'ulid',
        'spotify_id',
        'name',
        'image_url',
        'release_date',
        'total_tracks',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'release_date' => 'date',
    ];

    /** @return HasMany<Track, $this> */
    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class, 'album_id');
    }

    /** @return BelongsToMany<Artist, $this> */
    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(Artist::class, 'music_album_artists', 'album_id', 'artist_id');
    }
}
