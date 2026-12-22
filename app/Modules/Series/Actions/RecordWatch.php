<?php

declare(strict_types=1);

namespace App\Modules\Series\Actions;

use App\Modules\Series\Models\Episode;
use App\Modules\Series\Models\Watch;
use Illuminate\Support\Carbon;

final class RecordWatch
{
    public function execute(Episode $episode, string $precision, ?Carbon $date): Watch
    {
        $watchedDate = match ($precision) {
            'date' => $date,
            'month' => $date?->startOfMonth(),
            'year' => $date?->startOfYear(),
            default => null,
        };

        return Watch::create([
            'episode_id' => $episode->id,
            'precision' => $precision,
            'watched_date' => $watchedDate,
        ]);
    }
}
