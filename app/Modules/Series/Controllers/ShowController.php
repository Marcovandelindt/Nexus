<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Models\Show;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class ShowController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $shows = Show::when(
            $search !== '',
            fn ($query) => $query->whereIlike('name', "%{$search}%"),
        )
            ->withCount('episodes')
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        $slideshowShows = Show::whereNotNull('backdrop_path')
            ->select(['ulid', 'name', 'backdrop_path', 'first_air_date'])
            ->inRandomOrder()
            ->get();

        return view('series.shows.index', compact('shows', 'search', 'slideshowShows'));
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
