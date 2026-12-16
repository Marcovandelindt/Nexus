<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Actions\StoreCost;
use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\GameCost;
use App\Modules\PlayStation\Requests\StoreCostRequest;
use Illuminate\Http\RedirectResponse;

final class GameCostController extends Controller
{
    public function store(StoreCostRequest $request, Game $game, StoreCost $action): RedirectResponse
    {
        $action->execute($game, $request->input('label'), $request->input('price'));

        return redirect()->route('playstation.games.edit', $game);
    }

    public function destroy(Game $game, GameCost $cost): RedirectResponse
    {
        abort_if($cost->game_id !== $game->id, 404);

        $cost->delete();

        return redirect()->route('playstation.games.edit', $game);
    }
}
