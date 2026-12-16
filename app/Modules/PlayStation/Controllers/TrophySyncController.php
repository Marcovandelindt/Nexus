<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Actions\SyncTrophies;
use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Requests\SyncTrophiesRequest;
use Illuminate\Http\RedirectResponse;
use Throwable;

final class TrophySyncController extends Controller
{
    public function store(SyncTrophiesRequest $request, Game $game, SyncTrophies $action): RedirectResponse
    {
        try {
            $count = $action->execute($game, $request->validated()['npsso']);

            return redirect()
                ->route('playstation.games.show', $game)
                ->with('trophy_sync_result', $count);
        } catch (Throwable $e) {
            return redirect()
                ->route('playstation.games.show', $game)
                ->with('trophy_sync_error', $e->getMessage());
        }
    }
}
