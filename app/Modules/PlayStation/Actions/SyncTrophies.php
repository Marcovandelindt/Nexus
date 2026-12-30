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
        $client = new PsnClient($npsso);

        if ($game->np_communication_id === null) {
            ['id' => $npCommunicationId, 'serviceName' => $npServiceName] = $this->resolveNpCommunicationId($game, $client);
            $game->update(['np_communication_id' => $npCommunicationId]);
            $game->refresh();
        } else {
            $npServiceName = str_contains(strtolower((string) $game->platform), 'ps5') ? 'trophy2' : 'trophy';
        }

        try {
            $definitions = $client->fetchTrophyDefinitions((string) $game->np_communication_id, $npServiceName);
        } catch (RuntimeException) {
            // The stored platform may not match the actual trophy service — retry with the other one.
            $npServiceName = $npServiceName === 'trophy2' ? 'trophy' : 'trophy2';
            $definitions = $client->fetchTrophyDefinitions((string) $game->np_communication_id, $npServiceName);
        }

        $earned = $client->fetchEarnedTrophies((string) $game->np_communication_id, $npServiceName);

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
                'earned_rate' => isset($earnedData['trophyEarnedRate']) ? (float) $earnedData['trophyEarnedRate'] : null,
                'earned' => $isEarned,
                'earned_at' => $earnedAt,
                'progress' => $earnedData['progress'] ?? null,
                'progress_rate' => isset($earnedData['progressRate']) ? (float) $earnedData['progressRate'] : null,
            ]);

            $trophy->save();
        }

        return count($definitions);
    }

    /**
     * @return array{id: string, serviceName: string}
     */
    private function resolveNpCommunicationId(Game $game, PsnClient $client): array
    {
        $titles = $client->fetchUserTitles();
        $gameName = $this->normalizeName($game->name);
        $platform = strtoupper(trim((string) $game->platform));

        // Prefer name + platform match to handle multi-platform releases
        foreach ($titles as $title) {
            if ($this->normalizeName($title['trophyTitleName'] ?? '') === $gameName
                && strtoupper(trim($title['trophyTitlePlatform'] ?? '')) === $platform) {
                return [
                    'id' => (string) $title['npCommunicationId'],
                    'serviceName' => $this->serviceNameFromPlatform($title['trophyTitlePlatform'] ?? ''),
                ];
            }
        }

        // Fall back to name-only match
        foreach ($titles as $title) {
            if ($this->normalizeName($title['trophyTitleName'] ?? '') === $gameName) {
                return [
                    'id' => (string) $title['npCommunicationId'],
                    'serviceName' => $this->serviceNameFromPlatform($title['trophyTitlePlatform'] ?? ''),
                ];
            }
        }

        throw new RuntimeException(
            "Could not find \"{$game->name}\" in your PSN trophy list. "
            .'Set the NP Communication ID manually on the edit page.'
        );
    }

    private function serviceNameFromPlatform(string $trophyTitlePlatform): string
    {
        return str_contains(strtoupper($trophyTitlePlatform), 'PS5') ? 'trophy2' : 'trophy';
    }

    private function normalizeName(string $name): string
    {
        $name = preg_replace('/[\x{00AE}\x{2122}\x{00A9}]/u', '', $name) ?? $name;
        $name = preg_replace('/\s+/', ' ', $name) ?? $name;

        return strtolower(trim($name));
    }
}
