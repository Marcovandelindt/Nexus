<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Models\Game;
use Illuminate\Contracts\View\View;

final class GameController extends Controller
{
    public function index(): View
    {
        $games = Game::withCount('sessions')
            ->withSum('sessions', 'duration_seconds')
            ->withMax('sessions', 'started_at')
            ->orderByDesc('sessions_max_started_at')
            ->get();

        return view('playstation.games.index', compact('games'));
    }

    public function show(Game $game): View
    {
        $sessions = $game->sessions()
            ->orderByDesc('started_at')
            ->paginate(25);

        $totalSeconds = (int) $game->sessions()->sum('duration_seconds');
        $subtitle = $game->platform.' · '.$sessions->total().' '.str()->plural('session', $sessions->total()).' · '.Game::formatSeconds($totalSeconds);

        return view('playstation.games.show', compact('game', 'sessions', 'subtitle'));
    }
}
