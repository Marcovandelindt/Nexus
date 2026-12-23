<?php

declare(strict_types=1);

namespace App\Modules\Series\Actions;

use App\Modules\Series\Models\CastMember;
use App\Modules\Series\Models\Episode;
use App\Modules\Series\Models\Season;
use App\Modules\Series\Models\Show;
use App\Modules\Series\Services\TmdbClient;

final class ResyncShow
{
    public function __construct(private readonly TmdbClient $client) {}

    public function execute(Show $show): void
    {
        $data = $this->client->show($show->tmdb_id);

        $show->update([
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
            $this->syncSeason($show, (int) $seasonStub['season_number']);
        }

        $this->syncCast($show);
    }

    private function syncSeason(Show $show, int $seasonNumber): void
    {
        $data = $this->client->season($show->tmdb_id, $seasonNumber);

        $season = Season::firstOrNew(['show_id' => $show->id, 'season_number' => $seasonNumber]);

        $season->fill([
            'tmdb_id' => $data['id'],
            'name' => $data['name'],
            'overview' => $data['overview'] ?? null,
            'poster_path' => $data['poster_path'] ?? null,
            'episode_count' => count($data['episodes'] ?? []),
            'air_date' => $data['air_date'] ?: null,
        ])->save();

        foreach ($data['episodes'] ?? [] as $ep) {
            $episode = Episode::firstOrNew(['season_id' => $season->id, 'episode_number' => $ep['episode_number']]);

            $episode->fill([
                'show_id' => $show->id,
                'tmdb_id' => $ep['id'],
                'name' => $ep['name'],
                'overview' => $ep['overview'] ?? null,
                'air_date' => $ep['air_date'] ?: null,
                'still_path' => $ep['still_path'] ?? null,
                'runtime' => $ep['runtime'] ?: null,
            ])->save();
        }
    }

    private function syncCast(Show $show): void
    {
        $cast = $this->client->aggregateCredits($show->tmdb_id);

        $show->castMembers()->delete();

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
}
