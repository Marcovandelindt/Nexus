<?php

declare(strict_types=1);

namespace App\Modules\Movies\Actions;

use App\Modules\Movies\Models\CastMember;
use App\Modules\Movies\Models\Movie;
use App\Modules\Movies\Services\TmdbClient;
use Illuminate\Support\Str;

final class AddMovie
{
    public function __construct(private readonly TmdbClient $client) {}

    public function execute(int $tmdbId): Movie
    {
        $existing = Movie::where('tmdb_id', $tmdbId)->first();

        if ($existing !== null) {
            return $existing;
        }

        $data = $this->client->fetchMovie($tmdbId);

        $movie = Movie::create([
            'ulid' => strtolower((string) Str::ulid()),
            'tmdb_id' => $data['id'],
            'name' => $data['title'],
            'original_name' => $data['original_title'] ?? null,
            'overview' => $data['overview'] ?? null,
            'poster_path' => $data['poster_path'] ?? null,
            'backdrop_path' => $data['backdrop_path'] ?? null,
            'status' => $data['status'] ?? null,
            'release_date' => $data['release_date'] ?: null,
            'vote_average' => $data['vote_average'] ?? null,
            'runtime' => $data['runtime'] ?? null,
            'genres' => array_column($data['genres'] ?? [], 'name'),
        ]);

        $this->importCast($movie, $data['credits']['cast'] ?? []);

        return $movie;
    }

    /**
     * @param  array<int, array<string, mixed>>  $cast
     */
    private function importCast(Movie $movie, array $cast): void
    {
        $limited = array_slice($cast, 0, 50);

        foreach ($limited as $index => $person) {
            CastMember::create([
                'movie_id' => $movie->id,
                'tmdb_person_id' => $person['id'],
                'name' => $person['name'],
                'original_name' => $person['original_name'] ?? null,
                'character' => $person['character'] ?? null,
                'profile_path' => $person['profile_path'] ?? null,
                'sort_order' => $person['order'] ?? $index,
            ]);
        }
    }
}
