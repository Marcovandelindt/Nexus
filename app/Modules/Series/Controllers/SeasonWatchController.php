<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Actions\RecordWatch;
use App\Modules\Series\Models\Season;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class SeasonWatchController extends Controller
{
    public function store(Request $request, Season $season, RecordWatch $action): RedirectResponse
    {
        $data = $request->validate([
            'precision' => ['required', 'in:date,month,year,ever'],
            'watched_date' => ['nullable', 'string'],
        ]);

        $precision = $data['precision'];
        $raw = $data['watched_date'] ?? null;

        $date = match ($precision) {
            'date' => $raw !== null ? Carbon::parse($raw) : null,
            'month' => $raw !== null ? Carbon::createFromFormat('Y-m', $raw) : null,
            'year' => $raw !== null ? Carbon::createFromDate((int) $raw, 1, 1) : null,
            default => null,
        };

        foreach ($season->episodes as $episode) {
            $action->execute($episode, $precision, $date?->copy());
        }

        return redirect()->back();
    }
}
