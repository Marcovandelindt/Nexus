<?php

declare(strict_types=1);

namespace App\Modules\Music\Controllers;

use App\Modules\Music\Models\Credential;
use App\Modules\Music\Models\Play;
use App\Modules\Music\Models\Track;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function index(): View
    {
        $connected = Credential::exists();

        $totalPlays = $connected ? Play::count() : 0;

        $totalListeningMs = $connected
            ? Play::join('music_tracks', 'music_plays.track_id', '=', 'music_tracks.id')
                ->sum('music_tracks.duration_ms')
            : 0;

        $recentPlays = $connected
            ? Play::with(['track.artists', 'track.album'])
                ->orderByDesc('played_at')
                ->limit(20)
                ->get()
            : collect();

        return view('music.dashboard', [
            'connected' => $connected,
            'totalPlays' => $totalPlays,
            'totalListeningMs' => (int) $totalListeningMs,
            'recentPlays' => $recentPlays,
        ]);
    }
}
