<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Actions;

use App\Modules\PlayStation\Models\Game;
use App\Modules\PlayStation\Models\Session;
use App\Modules\PlayStation\Models\Trophy;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class GetStats
{
    /** @return array<string, mixed> */
    public function execute(?int $year): array
    {
        $session = fn () => Session::query()
            ->when($year !== null, fn ($q) => $q->whereYear('started_at', $year));

        $totalSeconds = (int) $session()->sum('duration_seconds');
        $sessionCount = $session()->count();
        $gameCount = Game::query()->where('is_hidden', false)->count();
        $avgSeconds = $sessionCount > 0 ? intdiv($totalSeconds, $sessionCount) : 0;

        $longestSession = $session()
            ->with('game')
            ->orderByDesc('duration_seconds')
            ->first();

        $mostPlayedGame = Game::query()
            ->where('is_hidden', false)
            ->withSum(
                ['sessions' => fn ($q) => $q->when($year !== null, fn ($q2) => $q2->whereYear('started_at', $year))],
                'duration_seconds'
            )
            ->orderByDesc('sessions_sum_duration_seconds')
            ->first();

        $mostTimeDayRow = DB::table('ps_sessions')
            ->when($year !== null, fn ($q) => $q->whereYear('started_at', $year))
            ->selectRaw('DATE(started_at) AS day, SUM(duration_seconds)::int AS total')
            ->groupBy('day')
            ->orderByDesc('total')
            ->first();

        $mostSessionsDayRow = DB::table('ps_sessions')
            ->when($year !== null, fn ($q) => $q->whereYear('started_at', $year))
            ->selectRaw('DATE(started_at) AS day, COUNT(*)::int AS total')
            ->groupBy('day')
            ->orderByDesc('total')
            ->first();

        $trophyBase = fn () => Trophy::query()
            ->where('earned', true)
            ->when($year !== null, fn ($q) => $q->whereYear('earned_at', $year));

        /** @var array<string, int> $trophies */
        $trophies = [
            'platinum' => $trophyBase()->where('type', 'platinum')->count(),
            'gold' => $trophyBase()->where('type', 'gold')->count(),
            'silver' => $trophyBase()->where('type', 'silver')->count(),
            'bronze' => $trophyBase()->where('type', 'bronze')->count(),
        ];
        $trophies['total'] = array_sum($trophies);

        // PostgreSQL DOW: 0=Sunday…6=Saturday → reorder to Mon–Sun
        $dowRaw = DB::table('ps_sessions')
            ->when($year !== null, fn ($q) => $q->whereYear('started_at', $year))
            ->selectRaw('EXTRACT(DOW FROM started_at)::int AS dow, SUM(duration_seconds)::int AS total')
            ->groupBy('dow')
            ->pluck('total', 'dow');

        $dowData = [];
        foreach ([1, 2, 3, 4, 5, 6, 0] as $pgDow) {
            $dowData[] = round((int) ($dowRaw[$pgDow] ?? 0) / 3600, 1);
        }

        // Session length distribution
        $lengthRow = DB::table('ps_sessions')
            ->when($year !== null, fn ($q) => $q->whereYear('started_at', $year))
            ->selectRaw("
                SUM(CASE WHEN duration_seconds < 900 THEN 1 ELSE 0 END)::int AS b1,
                SUM(CASE WHEN duration_seconds >= 900  AND duration_seconds < 1800  THEN 1 ELSE 0 END)::int AS b2,
                SUM(CASE WHEN duration_seconds >= 1800 AND duration_seconds < 3600  THEN 1 ELSE 0 END)::int AS b3,
                SUM(CASE WHEN duration_seconds >= 3600 AND duration_seconds < 7200  THEN 1 ELSE 0 END)::int AS b4,
                SUM(CASE WHEN duration_seconds >= 7200 AND duration_seconds < 10800 THEN 1 ELSE 0 END)::int AS b5,
                SUM(CASE WHEN duration_seconds >= 10800 THEN 1 ELSE 0 END)::int AS b6
            ")
            ->first();

        $sessionLengthData = [
            (int) ($lengthRow->b1 ?? 0),
            (int) ($lengthRow->b2 ?? 0),
            (int) ($lengthRow->b3 ?? 0),
            (int) ($lengthRow->b4 ?? 0),
            (int) ($lengthRow->b5 ?? 0),
            (int) ($lengthRow->b6 ?? 0),
        ];

        // Hours 0–23: total seconds started in each hour of the day
        $hourRaw = DB::table('ps_sessions')
            ->when($year !== null, fn ($q) => $q->whereYear('started_at', $year))
            ->selectRaw('EXTRACT(HOUR FROM started_at)::int AS hour, SUM(duration_seconds)::int AS total')
            ->groupBy('hour')
            ->pluck('total', 'hour');

        $hourlyData = [];
        for ($h = 0; $h < 24; $h++) {
            $hourlyData[] = round((int) ($hourRaw[$h] ?? 0) / 3600, 1);
        }

        // Consistency: streaks, days gamed, sessions per week, last played
        $sessionDates = DB::table('ps_sessions')
            ->when($year !== null, fn ($q) => $q->whereYear('started_at', $year))
            ->selectRaw('DISTINCT DATE(started_at) AS day')
            ->orderBy('day')
            ->pluck('day');

        $totalDaysGamed = $sessionDates->count();
        $firstDate = $sessionDates->isNotEmpty() ? Carbon::parse($sessionDates->first()) : null;
        $lastDate = $sessionDates->isNotEmpty() ? Carbon::parse($sessionDates->last()) : null;

        $daysSinceLastPlay = $lastDate
            ? (int) Carbon::now()->startOfDay()->diffInDays($lastDate->copy()->startOfDay())
            : null;

        $sessionsPerWeek = 0.0;
        if ($firstDate && $sessionCount > 0) {
            $periodEnd = ($year !== null && $year < (int) now()->year) ? $lastDate : Carbon::now();
            $days = max(7, (int) $firstDate->copy()->startOfDay()->diffInDays($periodEnd->copy()->startOfDay()) + 1);
            $sessionsPerWeek = round($sessionCount / ($days / 7), 1);
        }

        $longestStreak = 0;
        $currentStreak = 0;

        if ($totalDaysGamed > 0) {
            $datesArr = $sessionDates->all();
            $dateSet = array_flip($datesArr);
            $n = count($datesArr);

            // Longest streak — DateInterval::$days returns int, safe for ===
            $run = 1;
            $longest = 1;
            for ($i = 1; $i < $n; $i++) {
                $days = (new \DateTimeImmutable($datesArr[$i]))->diff(new \DateTimeImmutable($datesArr[$i - 1]))->days;
                if ($days === 1) {
                    $run++;
                    $longest = max($longest, $run);
                } else {
                    $run = 1;
                }
            }
            $longestStreak = $longest;

            // Current streak — walk backwards from today
            $check = (new \DateTimeImmutable('today'))->format('Y-m-d');
            if (!isset($dateSet[$check])) {
                $check = (new \DateTimeImmutable('yesterday'))->format('Y-m-d');
            }
            while (isset($dateSet[$check])) {
                $currentStreak++;
                $check = (new \DateTimeImmutable($check))->modify('-1 day')->format('Y-m-d');
            }
        }

        $mostTimeDayDate = isset($mostTimeDayRow->day) ? (string) $mostTimeDayRow->day : null;
        $mostSessionsDayDate = isset($mostSessionsDayRow->day) ? (string) $mostSessionsDayRow->day : null;

        $mostTimeDaySessions = $mostTimeDayDate !== null
            ? Session::query()->with('game')->whereDate('started_at', $mostTimeDayDate)->orderBy('started_at')->get()
            : collect();

        $mostSessionsDaySessions = $mostSessionsDayDate !== null && $mostSessionsDayDate !== $mostTimeDayDate
            ? Session::query()->with('game')->whereDate('started_at', $mostSessionsDayDate)->orderBy('started_at')->get()
            : $mostTimeDaySessions;

        return [
            'totalSeconds' => $totalSeconds,
            'sessionCount' => $sessionCount,
            'gameCount' => $gameCount,
            'avgSeconds' => $avgSeconds,
            'longestSession' => $longestSession,
            'mostPlayedGame' => $mostPlayedGame,
            'mostTimeDaySeconds' => isset($mostTimeDayRow->total) ? (int) $mostTimeDayRow->total : 0,
            'mostTimeDayDate' => $mostTimeDayDate,
            'mostTimeDaySessions' => $mostTimeDaySessions,
            'mostSessionsDayCount' => isset($mostSessionsDayRow->total) ? (int) $mostSessionsDayRow->total : 0,
            'mostSessionsDayDate' => $mostSessionsDayDate,
            'mostSessionsDaySessions' => $mostSessionsDaySessions,
            'trophies' => $trophies,
            'dowData' => $dowData,
            'hourlyData' => $hourlyData,
            'sessionLengthData'  => $sessionLengthData,
            'totalDaysGamed'     => $totalDaysGamed,
            'sessionsPerWeek'    => $sessionsPerWeek,
            'daysSinceLastPlay'  => $daysSinceLastPlay,
            'currentStreak'      => $currentStreak,
            'longestStreak'      => $longestStreak,
        ];
    }
}
