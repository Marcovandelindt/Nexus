<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Actions;

use App\Core\Integrations\Contracts\SyncResult;
use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\Session;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

final class SyncPlayStationSessions
{
    private const PLAYTIMES_URL = 'https://ps-timetracker.com/profile/%s/playtimes';

    public function __construct(
        private readonly string $username,
    ) {}

    public function execute(string $cookie): SyncResult
    {
        $imported = 0;
        $skipped = 0;
        $page = 1;
        $pageImported = 0;

        do {
            $sessions = $this->fetchPage($cookie, $page);

            if ($page === 1 && empty($sessions)) {
                throw new RuntimeException(
                    'No sessions found on page 1. The session cookie may be invalid or expired.'
                );
            }

            $pageImported = 0;

            foreach ($sessions as $data) {
                $game = Game::firstOrCreate(
                    ['external_id' => $data['gameExternalId']],
                    [
                        'ulid' => strtolower((string) Str::ulid()),
                        'name' => $data['gameName'],
                        'platform' => $data['platform'],
                    ]
                );

                $session = Session::firstOrCreate(
                    ['external_id' => $data['externalId']],
                    [
                        'ulid' => strtolower((string) Str::ulid()),
                        'game_id' => $game->id,
                        'duration_seconds' => $data['durationSeconds'],
                        'started_at' => $data['startedAt'],
                        'ended_at' => $data['endedAt'],
                    ]
                );

                if ($session->wasRecentlyCreated) {
                    $imported++;
                    $pageImported++;
                } else {
                    $skipped++;
                }
            }

            $page++;
        } while (count($sessions) === 100 && $pageImported > 0);

        return new SyncResult($imported, 0, $skipped, null);
    }

    /**
     * @return list<array{externalId: string, gameName: string, gameExternalId: string, platform: string, durationSeconds: int, startedAt: string, endedAt: string}>
     */
    private function fetchPage(string $cookie, int $page): array
    {
        $url = sprintf(self::PLAYTIMES_URL, $this->username);

        $response = Http::withHeaders([
            'Cookie' => "_my_app_session={$cookie}",
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            'Accept' => 'text/html,application/xhtml+xml',
        ])->timeout(15)->get($url, ['page' => $page]);

        if ($response->failed()) {
            return [];
        }

        return $this->parseHtml($response->body());
    }

    /**
     * @return list<array{externalId: string, gameName: string, gameExternalId: string, platform: string, durationSeconds: int, startedAt: string, endedAt: string}>
     */
    private function parseHtml(string $html): array
    {
        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $rows = $xpath->query('//table/tbody/tr');

        if ($rows === false || $rows->length === 0) {
            return [];
        }

        $sessions = [];

        foreach ($rows as $row) {
            $visibilityLinks = $xpath->query('.//a[contains(@href, "playtimes/")]/@href', $row);

            if ($visibilityLinks === false || $visibilityLinks->length === 0) {
                continue;
            }

            $href = $visibilityLinks->item(0)->nodeValue ?? '';

            if (! preg_match('/playtimes\/(\d+)\//', $href, $idMatch)) {
                continue;
            }

            $gameLinks = $xpath->query('.//a[contains(@href, "/game/")]', $row);

            if ($gameLinks === false || $gameLinks->length === 0) {
                continue;
            }

            $gameName = trim($gameLinks->item(0)->textContent);

            $gameHrefNodes = $xpath->query('.//a[contains(@href, "/game/")]/@href', $row);
            $gameHref = $gameHrefNodes !== false && $gameHrefNodes->length > 0
                ? ($gameHrefNodes->item(0)->nodeValue ?? '')
                : '';

            if (! preg_match('/\/game\/([A-Z0-9_]+)/', $gameHref, $gameIdMatch)) {
                continue;
            }

            $durationAttrs = $xpath->query('.//td[@data-sort]/@data-sort', $row);
            $durationSeconds = $durationAttrs !== false && $durationAttrs->length > 0
                ? (int) ($durationAttrs->item(0)->nodeValue ?? 0)
                : 0;

            $cells = $xpath->query('./td', $row);

            if ($cells === false) {
                continue;
            }

            $cellValues = [];

            foreach ($cells as $cell) {
                $cellValues[] = trim(preg_replace('/\s+/', ' ', $cell->textContent) ?? '');
            }

            // Cell layout: [0: visibility, 1: game, 2: platform, 3: duration, 4: start, 5: end, 6: edit]
            if (count($cellValues) < 6) {
                continue;
            }

            $sessions[] = [
                'externalId' => $idMatch[1],
                'gameName' => $gameName,
                'gameExternalId' => $gameIdMatch[1],
                'platform' => $cellValues[2],
                'durationSeconds' => $durationSeconds,
                'startedAt' => $cellValues[4],
                'endedAt' => $cellValues[5],
            ];
        }

        return $sessions;
    }
}
