<?php

declare(strict_types=1);

namespace App\Modules\Series\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class TmdbClient
{
    private const API_BASE = 'https://api.themoviedb.org/3';

    /**
     * @return list<array<string, mixed>>
     */
    public function searchShows(string $query): array
    {
        $response = $this->get('/search/tv', [
            'query' => $query,
            'language' => 'en-US',
            'page' => 1,
        ]);

        return $response->json('results', []);
    }

    /**
     * @return array<string, mixed>
     */
    public function show(int $tmdbId): array
    {
        return $this->get("/tv/{$tmdbId}", ['language' => 'en-US'])->json();
    }

    /**
     * @return array<string, mixed>
     */
    public function season(int $tmdbId, int $seasonNumber): array
    {
        return $this->get("/tv/{$tmdbId}/season/{$seasonNumber}", ['language' => 'en-US'])->json();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function aggregateCredits(int $tmdbId): array
    {
        $response = $this->get("/tv/{$tmdbId}/aggregate_credits", ['language' => 'en-US']);

        return $response->json('cast', []);
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private function get(string $path, array $query = []): Response
    {
        $response = null;

        for ($attempt = 0; $attempt < 3; $attempt++) {
            $response = Http::get(self::API_BASE.$path, array_merge($query, [
                'api_key' => config('services.tmdb.api_key'),
            ]));

            if ($response->status() !== 429) {
                break;
            }

            $wait = max(1, (int) $response->header('Retry-After'));
            sleep($wait);
        }

        /** @var Response $response */
        if (! $response->successful()) {
            throw new RuntimeException("TMDB request to {$path} failed: ".$response->body());
        }

        return $response;
    }
}
