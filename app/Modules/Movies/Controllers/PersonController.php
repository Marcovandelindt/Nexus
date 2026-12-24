<?php

declare(strict_types=1);

namespace App\Modules\Movies\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

final class PersonController extends Controller
{
    public function show(int $person): View
    {
        $seriesAppearances = DB::table('series_cast_members')
            ->join('series_shows', 'series_shows.id', '=', 'series_cast_members.show_id')
            ->where('series_cast_members.tmdb_person_id', $person)
            ->select([
                'series_cast_members.name',
                'series_cast_members.original_name',
                'series_cast_members.character',
                'series_cast_members.episode_count',
                'series_cast_members.profile_path',
                'series_shows.name as show_name',
                'series_shows.ulid as show_ulid',
                'series_shows.poster_path',
            ])
            ->orderByDesc('series_cast_members.episode_count')
            ->get();

        $movieAppearances = DB::table('movies_cast')
            ->join('movies_movies', 'movies_movies.id', '=', 'movies_cast.movie_id')
            ->where('movies_cast.tmdb_person_id', $person)
            ->select([
                'movies_cast.name',
                'movies_cast.original_name',
                'movies_cast.character',
                'movies_cast.profile_path',
                'movies_cast.sort_order',
                'movies_movies.name as movie_name',
                'movies_movies.ulid as movie_ulid',
                'movies_movies.poster_path',
                'movies_movies.release_date',
            ])
            ->orderBy('movies_cast.sort_order')
            ->get();

        abort_if($seriesAppearances->isEmpty() && $movieAppearances->isEmpty(), 404);

        $representative = $seriesAppearances->first() ?? $movieAppearances->first();

        return view('movies.people.show', compact('seriesAppearances', 'movieAppearances', 'representative'));
    }
}
