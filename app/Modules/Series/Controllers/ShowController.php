<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Models\Show;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ShowController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $shows = Show::when(
            $search !== '',
            fn ($query) => $query->whereRaw('name ILIKE ?', ["%{$search}%"]),
        )
            ->withCount('episodes')
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        $slideshowShows = Show::whereNotNull('backdrop_path')
            ->select(['series_shows.ulid', 'series_shows.name', 'series_shows.backdrop_path', 'series_shows.first_air_date', 'series_shows.genres'])
            ->selectSub(
                DB::table('series_watches')
                    ->select('watched_date')
                    ->join('series_episodes', 'series_episodes.id', '=', 'series_watches.episode_id')
                    ->whereColumn('series_episodes.show_id', 'series_shows.id')
                    ->whereNotNull('series_watches.watched_date')
                    ->orderByDesc('watched_date')
                    ->limit(1),
                'last_watched_at'
            )
            ->selectSub(
                DB::table('series_episodes')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('show_id', 'series_shows.id'),
                'total_episodes'
            )
            ->selectSub(
                DB::table('series_episodes')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('series_episodes.show_id', 'series_shows.id')
                    ->whereExists(
                        DB::table('series_watches')
                            ->whereColumn('series_watches.episode_id', 'series_episodes.id')
                    ),
                'watched_episodes'
            )
            ->inRandomOrder()
            ->get();

        return view('series.shows.index', compact('shows', 'search', 'slideshowShows'));
    }

    public function destroy(Show $show): RedirectResponse
    {
        $show->delete();

        return redirect()->route('series.shows.index')
            ->with('success', "\"{$show->name}\" has been removed.");
    }

    public function show(Show $show): View
    {
        $show->load(['seasons.episodes.watches']);

        $cast = $show->castMembers()->get();
        $visibleCast = $cast->take(20);
        $hiddenCast = $cast->skip(20);

        return view('series.shows.show', compact('show', 'visibleCast', 'hiddenCast'));
    }
}
