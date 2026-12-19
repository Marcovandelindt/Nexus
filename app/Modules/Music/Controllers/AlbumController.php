<?php

declare(strict_types=1);

namespace App\Modules\Music\Controllers;

use App\Modules\Music\Models\Album;
use App\Modules\Music\Models\Play;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

final class AlbumController extends Controller
{
    public function show(string $ulid): View
    {
        $album = Album::where('ulid', $ulid)
            ->with('artists')
            ->firstOrFail();

        $totalPlays = Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
            ->where('music_tracks.album_id', $album->id)
            ->count();

        $totalListeningMs = Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
            ->where('music_tracks.album_id', $album->id)
            ->sum('music_tracks.duration_ms');

        $tracks = $album->tracks()
            ->withCount('plays')
            ->orderBy('track_number')
            ->get();

        return view('music.albums.show', [
            'album' => $album,
            'totalPlays' => $totalPlays,
            'totalListeningMs' => (int) $totalListeningMs,
            'tracks' => $tracks,
        ]);
    }
}
