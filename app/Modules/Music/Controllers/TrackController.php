<?php

declare(strict_types=1);

namespace App\Modules\Music\Controllers;

use App\Modules\Music\Models\Track;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

final class TrackController extends Controller
{
    public function show(string $ulid): View
    {
        $track = Track::where('ulid', $ulid)
            ->with(['album.artists', 'artists'])
            ->firstOrFail();

        $playCount = $track->plays()->count();

        $playHistory = $track->plays()
            ->orderByDesc('played_at')
            ->get();

        return view('music.tracks.show', [
            'track' => $track,
            'playCount' => $playCount,
            'playHistory' => $playHistory,
        ]);
    }
}
