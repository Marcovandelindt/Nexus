<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Actions;

use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\GameNote;
use Illuminate\Support\Str;

final class StoreNote
{
    public function execute(Game $game, string $body): void
    {
        GameNote::create([
            'ulid' => strtolower((string) Str::ulid()),
            'game_id' => $game->id,
            'body' => $body,
        ]);
    }
}
