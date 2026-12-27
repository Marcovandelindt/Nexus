<?php

declare(strict_types=1);

namespace App\Modules\Movies\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Movies\Models\Movie;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class MovieController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $movies = Movie::when(
            $search !== '',
            fn ($query) => $query->whereIlike('name', "%{$search}%"),
        )
            ->withCount('watches')
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        $slideshowMovies = Movie::whereNotNull('backdrop_path')
            ->select(['movies_movies.ulid', 'movies_movies.name', 'movies_movies.backdrop_path', 'movies_movies.release_date', 'movies_movies.genres'])
            ->selectSub(
                DB::table('movies_watches')
                    ->select('watched_date')
                    ->whereColumn('movie_id', 'movies_movies.id')
                    ->whereNotNull('watched_date')
                    ->orderByDesc('watched_date')
                    ->limit(1),
                'last_watched_at'
            )
            ->selectSub(
                DB::table('movies_watches')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('movie_id', 'movies_movies.id'),
                'total_watches'
            )
            ->inRandomOrder()
            ->get();

        return view('movies.movies.index', compact('movies', 'search', 'slideshowMovies'));
    }

    public function destroy(Movie $movie): RedirectResponse
    {
        $movie->delete();

        return redirect()->route('movies.index')
            ->with('success', "\"{$movie->name}\" has been removed.");
    }

    public function show(Movie $movie): View
    {
        $movie->load(['watches']);
        $movie->load(['castMembers']);

        $cast = $movie->castMembers;
        $visibleCast = $cast->take(20);
        $hiddenCast = $cast->skip(20);

        return view('movies.movies.show', compact('movie', 'visibleCast', 'hiddenCast'));
    }
}
