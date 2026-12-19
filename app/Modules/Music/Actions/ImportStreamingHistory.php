<?php

declare(strict_types=1);

namespace App\Modules\Music\Actions;

use App\Modules\Music\Models\Album;
use App\Modules\Music\Models\Artist;
use App\Modules\Music\Models\Play;
use App\Modules\Music\Models\Track;
use App\Modules\Music\Services\SpotifyClient;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

final class ImportStreamingHistory
{
    private const MIN_MS_PLAYED = 30_000;

    public function execute(UploadedFile $file): int
    {
        $entries = json_decode($file->get(), true);

        if (! is_array($entries)) {
            throw new RuntimeException('Invalid JSON file.');
        }

        // Keep only music entries that were listened to long enough.
        $entries = array_filter($entries, fn (mixed $e) => is_array($e)
            && isset($e['spotify_track_uri'])
            && is_string($e['spotify_track_uri'])
            && str_starts_with($e['spotify_track_uri'], 'spotify:track:')
            && ($e['ms_played'] ?? 0) >= self::MIN_MS_PLAYED
        );

        if (empty($entries)) {
            return 0;
        }

        // Extract unique track IDs from URIs.
        $spotifyIds = array_values(array_unique(array_map(
            fn (array $e) => explode(':', $e['spotify_track_uri'])[2],
            $entries,
        )));

        $client = new SpotifyClient;
        $trackMap = $this->fetchAndUpsertTracks($client, $spotifyIds);
        $this->enrichArtists($client);

        $stored = 0;

        foreach ($entries as $entry) {
            $spotifyId = explode(':', $entry['spotify_track_uri'])[2];
            $trackId = $trackMap[$spotifyId] ?? null;

            if ($trackId === null) {
                continue;
            }

            $play = Play::firstOrCreate([
                'track_id' => $trackId,
                'played_at' => Carbon::parse($entry['ts'])->utc()->toDateTimeString(),
            ]);

            if ($play->wasRecentlyCreated) {
                $stored++;
            }
        }

        return $stored;
    }

    /**
     * Fetch full track data from Spotify in batches of 50, upsert into DB.
     *
     * @param  list<string>  $spotifyIds
     * @return array<string, int> Map of spotify_id → local track id
     */
    private function fetchAndUpsertTracks(SpotifyClient $client, array $spotifyIds): array
    {
        $map = [];

        // Tracks that already exist in the DB don't need an API call.
        $existing = Track::whereIn('spotify_id', $spotifyIds)
            ->pluck('id', 'spotify_id');

        foreach ($existing as $spotifyId => $id) {
            $map[$spotifyId] = $id;
        }

        $missing = array_values(array_filter(
            $spotifyIds,
            fn (string $id) => ! isset($map[$id]),
        ));

        foreach (array_chunk($missing, 50) as $index => $chunk) {
            if ($index > 0) {
                usleep(300_000); // 300 ms between batches to stay under the rate limit
            }

            $trackDataList = $client->tracks($chunk);

            foreach ($trackDataList as $trackData) {
                if (empty($trackData['id'])) {
                    continue;
                }

                $track = $this->upsertTrack($trackData);
                $map[$trackData['id']] = $track->id;
            }
        }

        return $map;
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
        $releaseDate = $this->parseReleaseDate(
            $albumData['release_date'] ?? null,
            $albumData['release_date_precision'] ?? null,
        );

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

    private function enrichArtists(SpotifyClient $client): void
    {
        $ids = Artist::whereNull('image_url')->pluck('spotify_id')->all();

        foreach (array_chunk($ids, 50) as $chunk) {
            foreach ($client->artists($chunk) as $data) {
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
