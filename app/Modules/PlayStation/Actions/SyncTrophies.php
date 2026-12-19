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
            $npCommunicationId = $this->resolveNpCommunicationId($game, $client);
            $game->update(['np_communication_id' => $npCommunicationId]);
            $game->refresh();
        }

        $npServiceName = str_contains(strtolower((string) $game->platform), 'ps5') ? 'trophy2' : 'trophy';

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

    private function resolveNpCommunicationId(Game $game, PsnClient $client): string
    {
        $titles = $client->fetchUserTitles();
        $gameName = $this->normalizeName($game->name);
        $platform = strtoupper(trim((string) $game->platform));

        // Prefer name + platform match to handle multi-platform releases
        foreach ($titles as $title) {
            if ($this->normalizeName($title['trophyTitleName'] ?? '') === $gameName
                && strtoupper(trim($title['trophyTitlePlatform'] ?? '')) === $platform) {
                return (string) $title['npCommunicationId'];
            }
        }

        // Fall back to name-only match
        foreach ($titles as $title) {
            if ($this->normalizeName($title['trophyTitleName'] ?? '') === $gameName) {
                return (string) $title['npCommunicationId'];
            }
        }

        throw new RuntimeException(
            "Could not find \"{$game->name}\" in your PSN trophy list. "
            .'Set the NP Communication ID manually on the edit page.'
        );
    }

    private function normalizeName(string $name): string
    {
        $name = preg_replace('/[\x{00AE}\x{2122}\x{00A9}]/u', '', $name) ?? $name;
        $name = preg_replace('/\s+/', ' ', $name) ?? $name;

        return strtolower(trim($name));
    }
}
