<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Actions;

use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\GameCost;
use Illuminate\Support\Str;

final class StoreCost
{
    public function execute(Game $game, string $label, string $price): void
    {
        GameCost::create([
            'ulid'    => strtolower((string) Str::ulid()),
            'game_id' => $game->id,
            'label'   => $label,
            'price'   => $price,
        ]);
    }
}
