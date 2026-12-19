<?php

declare(strict_types=1);

namespace App\Modules\Music\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Artist extends Model
{
    protected $table = 'music_artists';

    protected $fillable = [
        'ulid',
        'spotify_id',
        'name',
        'image_url',
        'genres',
        'popularity',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'genres' => 'array',
    ];

    /** @return BelongsToMany<Track, $this> */
    public function tracks(): BelongsToMany
    {
        return $this->belongsToMany(Track::class, 'music_track_artists', 'artist_id', 'track_id');
    }

    /** @return BelongsToMany<Album, $this> */
    public function albums(): BelongsToMany
    {
        return $this->belongsToMany(Album::class, 'music_album_artists', 'artist_id', 'album_id');
    }
}
