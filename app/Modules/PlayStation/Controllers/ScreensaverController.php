<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Models\Game;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

final class ScreensaverController extends Controller
{
    public function index(): View
    {
        $games = Game::query()
            ->where('is_hidden', false)
            ->whereNotNull('cover_path')
            ->withSum('sessions', 'duration_seconds')
            ->withMax('sessions', 'started_at')
            ->get()
            ->sortByDesc('sessions_sum_duration_seconds')
            ->values()
            ->map(fn (Game $game) => [
                'name'        => $game->name,
                'platform'    => $game->platform,
                'cover_url'   => $game->coverUrl(),
                'hours_played' => Game::formatSeconds((int) ($game->sessions_sum_duration_seconds ?? 0)),
                'last_played' => $game->sessions_max_started_at
                    ? Carbon::parse($game->sessions_max_started_at)->format('d M Y')
                    : null,
            ]);

        return view('playstation.screensaver.index', compact('games'));
    }
}
