<?php

declare(strict_types=1);

namespace App\Modules\Series\Actions;

use App\Modules\Series\Models\NetflixImportRow;
use App\Modules\Series\Support\NetflixXlsxParser;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;

final class ParseNetflixImport
{
    private const SEASON_PREFIXES = ['Seizoen', 'Season', 'Serie', 'Staffel', 'Saison', 'Stagione', 'Temporada', 'Part'];

    public function execute(UploadedFile $file): int
    {
        NetflixImportRow::truncate();

        $parser = new NetflixXlsxParser;
        $rawRows = $parser->parse($file->getRealPath());

        $toInsert = [];

        foreach ($rawRows as $raw) {
            $parsed = $this->parseTitle($raw['title']);
            $date = $this->parseDate($raw['date']);

            $toInsert[] = [
                'raw_title' => $raw['title'],
                'watched_on' => $date?->format('Y-m-d'),
                'show_name' => $parsed['show_name'] ?? null,
                'season_number' => $parsed['season_number'] ?? null,
                'episode_name' => $parsed['episode_name'] ?? null,
                'episode_id' => null,
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ];
        }

        foreach (array_chunk($toInsert, 500) as $chunk) {
            NetflixImportRow::insert($chunk);
        }

        return count($toInsert);
    }

    /**
     * @return array{show_name: string, season_number: int|null, episode_name: string|null}|null
     */
    private function parseTitle(string $title): ?array
    {
        $parts = array_map('trim', explode(': ', $title, 3));

        if (count($parts) === 1) {
            return ['show_name' => $parts[0], 'season_number' => null, 'episode_name' => null];
        }

        if (count($parts) === 2) {
            $seasonNumber = $this->extractSeasonNumber($parts[1]);

            return [
                'show_name' => $parts[0],
                'season_number' => $seasonNumber,
                'episode_name' => $seasonNumber === null ? $parts[1] : null,
            ];
        }

        return [
            'show_name' => $parts[0],
            'season_number' => $this->extractSeasonNumber($parts[1]),
            'episode_name' => $parts[2],
        ];
    }

    private function extractSeasonNumber(string $part): ?int
    {
        foreach (self::SEASON_PREFIXES as $prefix) {
            if (preg_match('/^'.preg_quote($prefix, '/').'\s+(\d+)$/i', $part, $m)) {
                return (int) $m[1];
            }
        }

        return null;
    }

    private function parseDate(string $raw): ?Carbon
    {
        try {
            return Carbon::createFromFormat('n/j/y', $raw);
        } catch (\Throwable) {
            return null;
        }
    }
}
