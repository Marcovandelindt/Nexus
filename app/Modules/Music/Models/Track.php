<?php

declare(strict_types=1);

namespace App\Modules\Music\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Track extends Model
{
    protected $table = 'music_tracks';

    protected $fillable = [
        'ulid',
        'spotify_id',
        'album_id',
        'title',
        'duration_ms',
        'popularity',
        'explicit',
        'preview_url',
        'track_number',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'explicit' => 'boolean',
    ];

    /** @return BelongsTo<Album, $this> */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class, 'album_id');
    }

    /** @return BelongsToMany<Artist, $this> */
    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(Artist::class, 'music_track_artists', 'track_id', 'artist_id');
    }

    /** @return HasMany<Play, $this> */
    public function plays(): HasMany
    {
        return $this->hasMany(Play::class, 'track_id');
    }

    public function formattedDuration(): string
    {
        $totalSeconds = (int) round($this->duration_ms / 1000);
        $minutes = intdiv($totalSeconds, 60);
        $seconds = $totalSeconds % 60;

        return sprintf('%d:%02d', $minutes, $seconds);
    }
}
