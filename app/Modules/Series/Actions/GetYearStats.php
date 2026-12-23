<?php

declare(strict_types=1);

namespace App\Modules\Series\Actions;

use App\Modules\Series\Models\Show;
use App\Modules\Series\Models\Watch;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

final class GetYearStats
{
    /** @return array<string, mixed> */
    public function execute(int $year): array
    {
        $watches = Watch::whereNotNull('watched_date')
            ->whereYear('watched_date', $year)
            ->with('episode.show')
            ->get();

        $episodeCount = $watches->count();
        $showCount = $watches->pluck('episode.show_id')->unique()->count();

        $firstWatch = $watches->isEmpty() ? null : Carbon::parse($watches->min('watched_date'));
        $lastWatch = $watches->isEmpty() ? null : Carbon::parse($watches->max('watched_date'));

        $totalMinutes = $watches->sum(fn (Watch $w) => $w->episode->runtime ?? 0);
        $runtimeKnown = $watches->contains(fn (Watch $w) => $w->episode->runtime !== null);

        $mostWatched = $watches
            ->groupBy(fn (Watch $w) => $w->episode->show_id)
            ->map(fn (Collection $group) => [
                'show' => $group->first()->episode->show,
                'count' => $group->count(),
            ])
            ->sortByDesc('count')
            ->take(10)
            ->values();

        $perMonth = collect(range(1, 12))->mapWithKeys(
            fn (int $m) => [$m => $watches->filter(fn (Watch $w) => $w->watched_date->month === $m)->count()]
        );

        /** @var Collection<int, Show> $shows */
        $shows = $watches->pluck('episode.show')->unique('id');

        $allGenres = [];
        foreach ($shows as $show) {
            foreach ($show->genres ?? [] as $genre) {
                $allGenres[] = $genre;
            }
        }

        $byGenre = collect($allGenres)
            ->countBy()
            ->sortByDesc(fn (int $c) => $c);

        return compact(
            'episodeCount',
            'showCount',
            'firstWatch',
            'lastWatch',
            'totalMinutes',
            'runtimeKnown',
            'mostWatched',
            'perMonth',
            'byGenre',
        );
    }
}
