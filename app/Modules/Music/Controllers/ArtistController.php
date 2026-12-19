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

        $rawAlbums = $artist->albums()
            ->withCount(['tracks as played_tracks_count' => function ($query) {
                $query->whereHas('plays');
            }])
            ->having('played_tracks_count', '>', 0)
            ->get();

        $albumPlayCounts = Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
            ->whereIn('music_tracks.album_id', $rawAlbums->pluck('id'))
            ->selectRaw('music_tracks.album_id, count(*) as play_count')
            ->groupBy('music_tracks.album_id')
            ->pluck('play_count', 'album_id');

        $albums = $rawAlbums
            ->sortByDesc(fn ($album) => $albumPlayCounts->get($album->id, 0))
            ->values()
            ->map(fn ($album) => [
                'model' => $album,
                'play_count' => (int) $albumPlayCounts->get($album->id, 0),
            ]);

        return view('music.artists.show', [
            'artist' => $artist,
            'totalPlays' => $totalPlays,
            'totalListeningMs' => (int) $totalListeningMs,
            'tracks' => $tracks,
            'albums' => $albums,
        ]);
    }
}
