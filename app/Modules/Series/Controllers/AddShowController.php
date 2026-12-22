<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Actions\AddShow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class AddShowController extends Controller
{
    public function store(Request $request, AddShow $action): JsonResponse|RedirectResponse
    {
        $request->validate([
            'tmdb_id' => ['required', 'integer'],
        ]);

        $show = $action->execute((int) $request->input('tmdb_id'));

        $showUrl = route('series.shows.show', $show);

        if ($request->wantsJson()) {
            return response()->json(['redirect' => $showUrl]);
        }

        return redirect($showUrl)->with('success', "\"{$show->name}\" added.");
    }
}
