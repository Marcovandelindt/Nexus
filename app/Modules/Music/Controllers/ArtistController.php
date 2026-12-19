<?php

declare(strict_types=1);

namespace App\Modules\Music\Controllers;

use App\Modules\Music\Models\Artist;
use App\Modules\Music\Models\Play;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

final class ArtistController extends Controller
{
    public function show(string $ulid): View
    {
        $artist = Artist::where('ulid', $ulid)->firstOrFail();

        $totalPlays = Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
            ->join('music_track_artists', 'music_tracks.id', '=', 'music_track_artists.track_id')
            ->where('music_track_artists.artist_id', $artist->id)
            ->count();

        $totalListeningMs = Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
            ->join('music_track_artists', 'music_tracks.id', '=', 'music_track_artists.track_id')
            ->where('music_track_artists.artist_id', $artist->id)
            ->sum('music_tracks.duration_ms');

        $tracks = $artist->tracks()
            ->withCount('plays')
            ->having('plays_count', '>', 0)
            ->orderByDesc('plays_count')
            ->get();

        $albums = $artist->albums()
            ->withCount(['tracks as played_tracks_count' => function ($query) {
                $query->whereHas('plays');
            }])
            ->having('played_tracks_count', '>', 0)
            ->get()
            ->map(function ($album) {
                $album->play_count = Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
                    ->where('music_tracks.album_id', $album->id)
                    ->count();

                return $album;
            })
            ->sortByDesc('play_count')
            ->values();

        return view('music.artists.show', [
            'artist' => $artist,
            'totalPlays' => $totalPlays,
            'totalListeningMs' => (int) $totalListeningMs,
            'tracks' => $tracks,
            'albums' => $albums,
        ]);
    }
}
