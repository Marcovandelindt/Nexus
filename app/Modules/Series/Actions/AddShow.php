<?php

declare(strict_types=1);

namespace App\Modules\Series\Actions;

use App\Modules\Series\Models\CastMember;
use App\Modules\Series\Models\Episode;
use App\Modules\Series\Models\Season;
use App\Modules\Series\Models\Show;
use App\Modules\Series\Services\TmdbClient;
use Illuminate\Support\Str;

final class AddShow
{
    public function __construct(private readonly TmdbClient $client) {}

    public function execute(int $tmdbId): Show
    {
        $existing = Show::where('tmdb_id', $tmdbId)->first();

        if ($existing !== null) {
            return $existing;
        }

        $data = $this->client->show($tmdbId);

        $show = Show::create([
            'ulid' => strtolower((string) Str::ulid()),
            'tmdb_id' => $data['id'],
            'name' => $data['name'],
            'original_name' => $data['original_name'] ?? null,
            'overview' => $data['overview'] ?? null,
            'poster_path' => $data['poster_path'] ?? null,
            'backdrop_path' => $data['backdrop_path'] ?? null,
            'status' => $data['status'] ?? null,
            'first_air_date' => $data['first_air_date'] ?: null,
            'vote_average' => $data['vote_average'] ?? null,
            'genres' => array_column($data['genres'] ?? [], 'name'),
        ]);

        foreach ($data['seasons'] ?? [] as $seasonStub) {
            $this->importSeason($show, $tmdbId, (int) $seasonStub['season_number']);
        }

        $this->importCast($show, $tmdbId);

        return $show;
    }

    private function importCast(Show $show, int $tmdbId): void
    {
        $cast = $this->client->aggregateCredits($tmdbId);

        foreach ($cast as $order => $person) {
            $roles = $person['roles'] ?? [];
            $character = implode(' / ', array_filter(array_column($roles, 'character'))) ?: null;

            CastMember::create([
                'show_id' => $show->id,
                'tmdb_person_id' => $person['id'],
                'name' => $person['name'],
                'original_name' => $person['original_name'],
                'character' => $character,
                'episode_count' => $person['total_episode_count'] ?? 0,
                'profile_path' => $person['profile_path'] ?? null,
                'sort_order' => $order,
            ]);
        }
    }

    private function importSeason(Show $show, int $tmdbId, int $seasonNumber): void
    {
        $data = $this->client->season($tmdbId, $seasonNumber);

        $season = Season::create([
            'show_id' => $show->id,
            'tmdb_id' => $data['id'],
            'season_number' => $data['season_number'],
            'name' => $data['name'],
            'overview' => $data['overview'] ?? null,
            'poster_path' => $data['poster_path'] ?? null,
            'episode_count' => count($data['episodes'] ?? []),
            'air_date' => $data['air_date'] ?: null,
        ]);

        foreach ($data['episodes'] ?? [] as $ep) {
            Episode::create([
                'season_id' => $season->id,
                'show_id' => $show->id,
                'tmdb_id' => $ep['id'],
                'episode_number' => $ep['episode_number'],
                'name' => $ep['name'],
                'overview' => $ep['overview'] ?? null,
                'air_date' => $ep['air_date'] ?: null,
                'still_path' => $ep['still_path'] ?? null,
                'runtime' => $ep['runtime'] ?: null,
            ]);
        }
    }
}
