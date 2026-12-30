<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Actions\UpdateGame;
use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\Session;
use App\Modules\PlayStation\Requests\UpdateGameRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

final class GameController extends Controller
{
    public function index(): View
    {
        $games = Game::where('is_hidden', false)
            ->withCount('sessions')
            ->withSum('sessions', 'duration_seconds')
            ->withMax('sessions', 'started_at')
            ->orderByDesc('sessions_max_started_at')
            ->get();

        $stats = [
            'total_seconds' => Session::sum('duration_seconds'),
            'game_count' => $games->count(),
            'session_count' => Session::count(),
        ];

        return view('playstation.games.index', compact('games', 'stats'));
    }

    public function edit(Game $game): View
    {
        $game->load('costs');

        return view('playstation.games.edit', compact('game'));
    }

    public function update(UpdateGameRequest $request, Game $game, UpdateGame $action): RedirectResponse
    {
        $action->execute(
            $game,
            $request->file('cover'),
            $request->input('price'),
            $request->input('np_communication_id'),
            (bool) $request->input('is_hidden'),
            $request->input('story_completed_at'),
            $request->integer('story_completion_hours') ?: null,
            $request->integer('story_completion_minutes') ?: null,
        );

        return redirect()->route('playstation.games.show', $game);
    }

    public function show(Game $game): View
    {
        $sessions = $game->sessions()
            ->orderByDesc('started_at')
            ->paginate(25);

        $game->load('costs', 'notes', 'todos');
        $totalSeconds = (int) $game->sessions()->sum('duration_seconds');
        $sessionCount = $sessions->total();
        $avgSeconds = $sessionCount > 0 ? intdiv($totalSeconds, $sessionCount) : 0;
        $subtitle = $game->platform.' · '.$sessionCount.' '.str()->plural('session', $sessionCount).' · '.Game::formatSeconds($totalSeconds);

        $trophies = $game->trophies()->orderByRaw("CASE type WHEN 'platinum' THEN 1 WHEN 'gold' THEN 2 WHEN 'silver' THEN 3 WHEN 'bronze' THEN 4 ELSE 5 END, external_id")->get();
        $earnedCount = $trophies->where('earned', true)->count();
        $totalTrophies = $trophies->count();
        $trophiesByType = $trophies->groupBy('type');

        $monthlySeconds = $game->sessions()
            ->selectRaw("TO_CHAR(started_at, 'YYYY-MM') as month, SUM(duration_seconds) as total_seconds")
            ->groupByRaw("TO_CHAR(started_at, 'YYYY-MM')")
            ->orderBy('month')
            ->pluck('total_seconds', 'month');

        $chartData = [
            'labels' => $monthlySeconds->keys()->all(),
            'data' => $monthlySeconds->map(fn ($s) => round((int) $s / 3600, 1))->values()->all(),
        ];

        return view('playstation.games.show', compact(
            'game', 'sessions', 'subtitle', 'totalSeconds', 'sessionCount', 'avgSeconds',
            'trophies', 'earnedCount', 'totalTrophies', 'trophiesByType', 'chartData'
        ));
    }
}
