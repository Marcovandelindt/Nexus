<?php

declare(strict_types=1);

namespace App\Modules\Music\Controllers;

use App\Modules\Music\Models\Album;
use App\Modules\Music\Models\Artist;
use App\Modules\Music\Models\Credential;
use App\Modules\Music\Models\Play;
use App\Modules\Music\Models\Track;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function index(): View
    {
        $connected = Credential::exists();

        if (! $connected) {
            return view('music.dashboard', [
                'connected' => false,
                'totalPlays' => 0,
                'totalListeningMs' => 0,
                'recentPlays' => collect(),
                'weekly' => null,
            ]);
        }

        $totalPlays = Play::count();

        $totalListeningMs = (int) Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
            ->sum('music_tracks.duration_ms');

        $recentPlays = Play::with(['track.artists', 'track.album'])
            ->orderByDesc('played_at')
            ->limit(20)
            ->get();

        $weekly = $this->weeklyStats();

        return view('music.dashboard', [
            'connected' => $connected,
            'totalPlays' => $totalPlays,
            'totalListeningMs' => $totalListeningMs,
            'recentPlays' => $recentPlays,
            'weekly' => $weekly,
        ]);
    }

    /** @return array<string, mixed> */
    private function weeklyStats(): array
    {
        $since = Carbon::now()->subDays(7);

        $plays = (int) Play::where('played_at', '>=', $since)->count();

        $listeningMs = (int) Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
            ->where('music_plays.played_at', '>=', $since)
            ->sum('music_tracks.duration_ms');

        $topTrack = Track::select('music_tracks.*')
            ->selectRaw('count(music_plays.id) as week_play_count')
            ->join('music_plays', 'music_tracks.id', '=', 'music_plays.track_id')
            ->where('music_plays.played_at', '>=', $since)
            ->with(['artists', 'album'])
            ->groupBy('music_tracks.id')
            ->orderByDesc('week_play_count')
            ->first();

        $topArtist = Artist::select('music_artists.*')
            ->selectRaw('count(music_plays.id) as week_play_count')
            ->join('music_track_artists', 'music_artists.id', '=', 'music_track_artists.artist_id')
            ->join('music_plays', 'music_track_artists.track_id', '=', 'music_plays.track_id')
            ->where('music_plays.played_at', '>=', $since)
            ->groupBy('music_artists.id')
            ->orderByDesc('week_play_count')
            ->first();

        $topAlbum = Album::select('music_albums.*')
            ->selectRaw('count(music_plays.id) as week_play_count')
            ->join('music_tracks', 'music_albums.id', '=', 'music_tracks.album_id')
            ->join('music_plays', 'music_tracks.id', '=', 'music_plays.track_id')
            ->where('music_plays.played_at', '>=', $since)
            ->with('artists')
            ->groupBy('music_albums.id')
            ->orderByDesc('week_play_count')
            ->first();

        return compact('plays', 'listeningMs', 'topTrack', 'topArtist', 'topAlbum');
    }
}
