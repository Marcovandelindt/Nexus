<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Actions\StoreNote;
use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\GameNote;
use App\Modules\PlayStation\Requests\StoreNoteRequest;
use Illuminate\Http\RedirectResponse;

final class GameNoteController extends Controller
{
    public function store(StoreNoteRequest $request, Game $game, StoreNote $action): RedirectResponse
    {
        $action->execute($game, $request->input('body'));

        return redirect()->to(route('playstation.games.show', $game).'#tab-notes');
    }

    public function destroy(Game $game, GameNote $note): RedirectResponse
    {
        abort_if($note->game_id !== $game->id, 404);
        $note->delete();

        return redirect()->to(route('playstation.games.show', $game).'#tab-notes');
    }
}
