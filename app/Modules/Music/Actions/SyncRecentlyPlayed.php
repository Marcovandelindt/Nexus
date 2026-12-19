<?php

declare(strict_types=1);

namespace App\Modules\Music\Actions;

use App\Modules\Music\Models\Album;
use App\Modules\Music\Models\Artist;
use App\Modules\Music\Models\Play;
use App\Modules\Music\Models\Track;
use App\Modules\Music\Services\SpotifyClient;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

final class SyncRecentlyPlayed
{
    private const MIN_LISTEN_MS = 30_000;

    public function execute(): int
    {
        $items = (new SpotifyClient)->recentlyPlayed();

        if (empty($items)) {
            return 0;
        }

        // Sort ascending so we can compare consecutive timestamps.
        usort($items, fn ($a, $b) => strcmp($a['played_at'], $b['played_at']));

        $stored = 0;

        foreach ($items as $index => $item) {
            $trackData = $item['track'] ?? null;

            if ($trackData === null) {
                continue;
            }

            $playedAt = Carbon::parse($item['played_at']);
            $durationMs = (int) ($trackData['duration_ms'] ?? 0);

            // Estimate listen time from gap to next play, capped at track duration.
            $nextItem = $items[$index + 1] ?? null;
            $gapMs = $nextItem !== null
                ? Carbon::parse($nextItem['played_at'])->diffInMilliseconds($playedAt)
                : $durationMs;

            $estimatedMs = min($durationMs, $gapMs);

            if ($estimatedMs < self::MIN_LISTEN_MS) {
                continue;
            }

            $track = $this->upsertTrack($trackData);

            $play = Play::firstOrCreate([
                'track_id' => $track->id,
                'played_at' => $playedAt->utc()->toDateTimeString(),
            ]);

            if ($play->wasRecentlyCreated) {
                $stored++;
            }
        }

        return $stored;
    }

    /** @param array<string, mixed> $trackData */
    private function upsertTrack(array $trackData): Track
    {
        $albumData = $trackData['album'] ?? [];
        $album = $this->upsertAlbum($albumData);

        $track = Track::updateOrCreate(
            ['spotify_id' => $trackData['id']],
            [
                'ulid' => fn () => strtolower((string) Str::ulid()),
                'album_id' => $album->id,
                'title' => $trackData['name'],
                'duration_ms' => $trackData['duration_ms'],
                'popularity' => $trackData['popularity'] ?? null,
                'explicit' => $trackData['explicit'] ?? false,
                'preview_url' => $trackData['preview_url'] ?? null,
                'track_number' => $trackData['track_number'] ?? null,
            ],
        );

        if ($track->wasRecentlyCreated) {
            $track->ulid = strtolower((string) Str::ulid());
            $track->save();
        }

        $artistIds = array_map(
            fn (mixed $a) => $this->upsertArtist((array) $a)->id,
            (array) ($trackData['artists'] ?? []),
        );

        $track->artists()->sync($artistIds);

        return $track;
    }

    /** @param array<string, mixed> $albumData */
    private function upsertAlbum(array $albumData): Album
    {
        $releaseDate = $this->parseReleaseDate($albumData['release_date'] ?? null, $albumData['release_date_precision'] ?? null);

        $album = Album::updateOrCreate(
            ['spotify_id' => $albumData['id']],
            [
                'name' => $albumData['name'],
                'image_url' => $albumData['images'][0]['url'] ?? null,
                'release_date' => $releaseDate,
                'total_tracks' => $albumData['total_tracks'] ?? null,
            ],
        );

        if ($album->wasRecentlyCreated) {
            $album->ulid = strtolower((string) Str::ulid());
            $album->save();
        }

        $artistIds = array_map(
            fn (mixed $a) => $this->upsertArtist((array) $a)->id,
            (array) ($albumData['artists'] ?? []),
        );

        $album->artists()->sync($artistIds);

        return $album;
    }

    /** @param array<string, mixed> $artistData */
    private function upsertArtist(array $artistData): Artist
    {
        $artist = Artist::updateOrCreate(
            ['spotify_id' => $artistData['id']],
            [
                'name' => $artistData['name'],
                'image_url' => $artistData['images'][0]['url'] ?? null,
                'genres' => $artistData['genres'] ?? null,
                'popularity' => $artistData['popularity'] ?? null,
            ],
        );

        if ($artist->wasRecentlyCreated) {
            $artist->ulid = strtolower((string) Str::ulid());
            $artist->save();
        }

        return $artist;
    }

    private function parseReleaseDate(?string $date, ?string $precision): ?string
    {
        if ($date === null) {
            return null;
        }

        return match ($precision) {
            'year' => $date.'-01-01',
            'month' => $date.'-01',
            default => $date,
        };
    }
}
