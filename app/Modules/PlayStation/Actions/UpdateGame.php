<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Actions;

use App\Modules\PlayStation\Models\Game;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class UpdateGame
{
    public function execute(
        Game $game,
        ?UploadedFile $cover,
        ?string $price,
        ?string $npCommunicationId,
        bool $isHidden = false,
        ?string $storyCompletedAt = null,
        ?int $storyCompletionHours = null,
        ?int $storyCompletionMinutes = null,
    ): void {
        $totalMinutes = null;
        if ($storyCompletionHours !== null || $storyCompletionMinutes !== null) {
            $totalMinutes = (($storyCompletionHours ?? 0) * 60) + ($storyCompletionMinutes ?? 0);
        }

        $data = [
            'price' => $price !== '' ? $price : null,
            'np_communication_id' => $npCommunicationId !== '' ? $npCommunicationId : null,
            'is_hidden' => $isHidden,
            'story_completed_at' => $storyCompletedAt !== '' ? $storyCompletedAt : null,
            'story_completion_minutes' => $totalMinutes,
        ];

        if ($cover !== null) {
            if ($game->cover_path !== null) {
                Storage::disk('public')->delete($game->cover_path);
            }

            $data['cover_path'] = $cover->store('playstation/covers', 'public');
        }

        $game->update($data);
    }
}
