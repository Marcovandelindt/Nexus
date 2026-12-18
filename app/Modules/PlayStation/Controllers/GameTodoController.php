<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Actions\StoreTodo;
use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\GameTodo;
use App\Modules\PlayStation\Requests\StoreTodoRequest;
use Illuminate\Http\RedirectResponse;

final class GameTodoController extends Controller
{
    public function store(StoreTodoRequest $request, Game $game, StoreTodo $action): RedirectResponse
    {
        $action->execute($game, $request->input('body'), $request->input('location'));

        return redirect()->route('playstation.games.show', $game);
    }

    public function update(Game $game, GameTodo $todo): RedirectResponse
    {
        abort_if($todo->game_id !== $game->id, 404);
        $completed = ! $todo->completed;
        $todo->update([
            'completed' => $completed,
            'completed_at' => $completed ? now() : null,
        ]);

        return redirect()->route('playstation.games.show', $game);
    }

    public function destroy(Game $game, GameTodo $todo): RedirectResponse
    {
        abort_if($todo->game_id !== $game->id, 404);
        $todo->delete();

        return redirect()->route('playstation.games.show', $game);
    }
}
