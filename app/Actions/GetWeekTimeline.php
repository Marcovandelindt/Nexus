<?php

declare(strict_types=1);

namespace App\Actions;

use App\Modules\Movies\Models\Watch as MovieWatch;
use App\Modules\Music\Models\Play;
use App\Modules\PlayStation\Models\Session;
use App\Modules\Series\Models\Watch as SeriesWatch;
use Carbon\Carbon;
use Illuminate\Support\Collection;

final class GetWeekTimeline
{
    /**
     * @return array{days: list<array{date: Carbon, label: string, shortLabel: string, isToday: bool, series: Collection<int, SeriesWatch>, movies: Collection<int, MovieWatch>, playstation: Collection<int, Session>, music: Collection<int, Play>}>, stats: array{episodes: int, playstationSeconds: int, musicPlays: int}}
     */
    public function execute(): array
    {
        $monday = now()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $sunday = $monday->copy()->endOfWeek(Carbon::SUNDAY);

        $seriesWatches = SeriesWatch::query()
            ->with(['episode.show', 'episode.season'])
            ->where('precision', 'date')
            ->whereBetween('watched_date', [$monday->toDateString(), $sunday->toDateString()])
            ->orderBy('watched_date')
            ->get();

        $movieWatches = MovieWatch::query()
            ->with('movie')
            ->where('precision', 'date')
            ->whereBetween('watched_date', [$monday->toDateString(), $sunday->toDateString()])
            ->orderBy('watched_date')
            ->get();

        $psSessions = Session::query()
            ->with('game')
            ->whereBetween('started_at', [$monday->toDateTimeString(), $sunday->toDateTimeString()])
            ->orderBy('started_at')
            ->get();

        $musicPlays = Play::query()
            ->with('track.artists')
            ->whereBetween('played_at', [$monday->toDateTimeString(), $sunday->toDateTimeString()])
            ->orderBy('played_at')
            ->get();

        $days = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $monday->copy()->addDays($i);
            $dateStr = $date->toDateString();

            $days[] = [
                'date' => $date,
                'label' => $date->format('l'),
                'shortLabel' => $date->format('D'),
                'isToday' => $date->isToday(),
                'series' => $seriesWatches
                    ->filter(fn (SeriesWatch $w) => $w->watched_date->toDateString() === $dateStr)
                    ->values(),
                'movies' => $movieWatches
                    ->filter(fn (MovieWatch $w) => $w->watched_date->toDateString() === $dateStr)
                    ->values(),
                'playstation' => $psSessions
                    ->filter(fn (Session $s) => $s->started_at->toDateString() === $dateStr)
                    ->values(),
                'music' => $musicPlays
                    ->filter(fn (Play $p) => $p->played_at->toDateString() === $dateStr)
                    ->values(),
            ];
        }

        return [
            'days' => $days,
            'stats' => [
                'episodes' => $seriesWatches->count(),
                'playstationSeconds' => (int) $psSessions->sum('duration_seconds'),
                'musicPlays' => $musicPlays->count(),
            ],
        ];
    }
}
