<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Actions\GetYearStats;
use App\Modules\Series\Models\Watch;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class StatsController extends Controller
{
    public function index(Request $request, GetYearStats $action): View
    {
        $availableYears = Watch::whereNotNull('watched_date')
            ->selectRaw('EXTRACT(YEAR FROM watched_date)::int AS year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn ($y) => (int) $y);

        if ($availableYears->isEmpty()) {
            $availableYears = collect([now()->year]);
        }

        $year = (int) $request->get('year', $availableYears->first());

        $stats = $action->execute($year);

        return view('series.stats.index', array_merge($stats, compact('year', 'availableYears')));
    }
}
