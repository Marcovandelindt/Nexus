<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Actions\GetStats;
use App\Modules\PlayStation\Models\Session;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class StatsController extends Controller
{
    public function index(Request $request, GetStats $action): View
    {
        $availableYears = Session::query()
            ->selectRaw('EXTRACT(YEAR FROM started_at)::int AS year')
            ->groupBy('year')
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn ($y) => (int) $y);

        $year = $request->filled('year') ? (int) $request->get('year') : null;

        $stats = $action->execute($year);

        return view('playstation.stats.index', array_merge($stats, compact('year', 'availableYears')));
    }
}
