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
    public function execute(): int
    {
        $client = new SpotifyClient;
        $items = $client->recentlyPlayed();

        if (empty($items)) {
            return 0;
        }

        $stored = 0;

        foreach ($items as $item) {
            $trackData = $item['track'] ?? null;

            if ($trackData === null) {
                continue;
            }

            $track = $this->upsertTrack($trackData);

            $play = Play::firstOrCreate([
                'track_id' => $track->id,
                'played_at' => Carbon::parse($item['played_at'])->utc()->toDateTimeString(),
            ]);

            if ($play->wasRecentlyCreated) {
                $stored++;
            }
        }

        $this->enrichArtists($client);

        return $stored;
    }

    private function enrichArtists(SpotifyClient $client): void
    {
        $ids = Artist::whereNull('image_url')
            ->pluck('spotify_id')
            ->all();

        foreach (array_chunk($ids, 50) as $chunk) {
            $artistData = $client->artists($chunk);

            foreach ($artistData as $data) {
                if (empty($data['id'])) {
                    continue;
                }

                Artist::where('spotify_id', $data['id'])->update([
                    'image_url' => $data['images'][0]['url'] ?? null,
                    'genres' => $data['genres'] ?? null,
                    'popularity' => $data['popularity'] ?? null,
                ]);
            }
        }
    }

    /** @param array<string, mixed> $trackData */
    private function upsertTrack(array $trackData): Track
    {
        $albumData = $trackData['album'] ?? [];
        $album = $this->upsertAlbum($albumData);

        $track = Track::firstOrNew(['spotify_id' => $trackData['id']]);

        if (! $track->exists) {
            $track->ulid = strtolower((string) Str::ulid());
        }

        $track->fill([
            'album_id' => $album->id,
            'title' => $trackData['name'],
            'duration_ms' => $trackData['duration_ms'],
            'popularity' => $trackData['popularity'] ?? null,
            'explicit' => $trackData['explicit'] ?? false,
            'preview_url' => $trackData['preview_url'] ?? null,
            'track_number' => $trackData['track_number'] ?? null,
        ])->save();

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

        $album = Album::firstOrNew(['spotify_id' => $albumData['id']]);

        if (! $album->exists) {
            $album->ulid = strtolower((string) Str::ulid());
        }

        $album->fill([
            'name' => $albumData['name'],
            'image_url' => $albumData['images'][0]['url'] ?? null,
            'release_date' => $releaseDate,
            'total_tracks' => $albumData['total_tracks'] ?? null,
        ])->save();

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
        $artist = Artist::firstOrNew(['spotify_id' => $artistData['id']]);

        if (! $artist->exists) {
            $artist->ulid = strtolower((string) Str::ulid());
        }

        $artist->fill([
            'name' => $artistData['name'],
            'image_url' => $artistData['images'][0]['url'] ?? null,
            'genres' => $artistData['genres'] ?? null,
            'popularity' => $artistData['popularity'] ?? null,
        ])->save();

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
