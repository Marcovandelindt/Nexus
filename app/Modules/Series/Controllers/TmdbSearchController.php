<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Models\Show;
use App\Modules\Series\Services\TmdbClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class TmdbSearchController extends Controller
{
    public function __construct(private readonly TmdbClient $client) {}

    public function index(Request $request): JsonResponse
    {
        $query = $request->string('q')->toString();

        if ($query === '') {
            return response()->json([]);
        }

        $results = $this->client->searchShows($query);

        $tmdbIds = array_column($results, 'id');

        $existingTmdbIds = Show::whereIn('tmdb_id', $tmdbIds)
            ->pluck('tmdb_id')
            ->all();

        $payload = array_map(function (array $r) use ($existingTmdbIds): array {
            return [
                'id' => $r['id'],
                'name' => $r['name'],
                'year' => isset($r['first_air_date']) ? substr($r['first_air_date'], 0, 4) : null,
                'overview' => $r['overview'] ?? null,
                'poster_path' => $r['poster_path'] ?? null,
                'already_added' => in_array($r['id'], $existingTmdbIds, true),
            ];
        }, $results);

        return response()->json($payload);
    }
}
