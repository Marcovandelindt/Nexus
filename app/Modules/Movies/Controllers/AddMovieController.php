<?php

declare(strict_types=1);

namespace App\Modules\Movies\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Movies\Actions\AddMovie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class AddMovieController extends Controller
{
    public function store(Request $request, AddMovie $action): JsonResponse|RedirectResponse
    {
        $request->validate([
            'tmdb_id' => ['required', 'integer'],
        ]);

        $movie = $action->execute((int) $request->input('tmdb_id'));

        $movieUrl = route('movies.show', $movie);

        if ($request->wantsJson()) {
            return response()->json(['redirect' => $movieUrl]);
        }

        return redirect($movieUrl)->with('success', "\"{$movie->name}\" added.");
    }
}
