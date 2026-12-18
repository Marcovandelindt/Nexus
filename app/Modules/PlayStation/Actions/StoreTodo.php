<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Actions;

use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\GameTodo;
use Illuminate\Support\Str;

final class StoreTodo
{
    public function execute(Game $game, string $body, ?string $location): void
    {
        GameTodo::create([
            'ulid' => strtolower((string) Str::ulid()),
            'game_id' => $game->id,
            'body' => $body,
            'location' => $location,
        ]);
    }
}
