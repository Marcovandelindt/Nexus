<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Actions;

use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\Trophy;
use App\Modules\PlayStation\Services\PsnClient;
use Illuminate\Support\Str;
use RuntimeException;

final class SyncTrophies
{
    public function execute(Game $game, string $npsso): int
    {
        if ($game->np_communication_id === null) {
            throw new RuntimeException('No NP Communication ID set for this game. Add it on the edit page.');
        }

        $npServiceName = str_contains(strtolower((string) $game->platform), 'ps5') ? 'trophy2' : 'trophy';

        $client = new PsnClient($npsso);

        $definitions = $client->fetchTrophyDefinitions($game->np_communication_id, $npServiceName);
        $earned = $client->fetchEarnedTrophies($game->np_communication_id, $npServiceName);

        $earnedMap = collect($earned)->keyBy('trophyId');

        foreach ($definitions as $def) {
            $trophyId = $def['trophyId'] ?? null;

            if ($trophyId === null) {
                continue;
            }

            $earnedData = $earnedMap->get($trophyId);
            $isEarned = (bool) ($earnedData['earned'] ?? false);
            $earnedAt = $isEarned && isset($earnedData['earnedDateTime'])
                ? $earnedData['earnedDateTime']
                : null;

            $trophy = Trophy::firstOrNew([
                'game_id' => $game->id,
                'external_id' => $trophyId,
            ]);

            if (! $trophy->exists) {
                $trophy->ulid = strtolower((string) Str::ulid());
            }

            $trophy->fill([
                'title' => $def['trophyName'] ?? 'Hidden Trophy',
                'description' => $def['trophyDetail'] ?? null,
                'type' => $def['trophyType'] ?? 'bronze',
                'icon_url' => $def['trophyIconUrl'] ?? null,
                'earned_rate' => isset($def['trophyEarnedRate']) ? (float) $def['trophyEarnedRate'] : null,
                'earned' => $isEarned,
                'earned_at' => $earnedAt,
            ]);

            $trophy->save();
        }

        return count($definitions);
    }
}
