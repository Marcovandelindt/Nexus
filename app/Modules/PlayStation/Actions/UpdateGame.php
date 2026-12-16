<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Actions;

use App\Modules\PlayStation\Models\Game;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class UpdateGame
{
    public function execute(Game $game, UploadedFile $cover): void
    {
        if ($game->cover_path !== null) {
            Storage::disk('public')->delete($game->cover_path);
        }

        $path = $cover->store('playstation/covers', 'public');

        $game->update(['cover_path' => $path]);
    }
}
